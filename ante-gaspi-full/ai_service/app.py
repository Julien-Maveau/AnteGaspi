"""
Ante Gaspi - Microservice IA
FastAPI + statsmodels (SARIMA) - Compatible Python 3.14

Installation :
    pip install fastapi uvicorn statsmodels pandas numpy

Demarrage :
    uvicorn app:app --host 0.0.0.0 --port 8001
"""

from fastapi import FastAPI, HTTPException, Depends, Header
from pydantic import BaseModel
from typing import List, Optional
import pandas as pd
import numpy as np
import os
import warnings
warnings.filterwarnings("ignore")

app = FastAPI(title="Ante Gaspi AI Service", version="2.0.0")

AI_TOKEN = os.getenv("AI_SERVICE_TOKEN", "your-secret-token-here")


# -- Auth simple par token ---------------------------------------------------
def verify_token(authorization: str = Header(None)):
    if authorization != f"Bearer {AI_TOKEN}":
        raise HTTPException(status_code=401, detail="Token invalide")


# -- Schemas Pydantic --------------------------------------------------------
class SalePoint(BaseModel):
    ds: str    # date ISO : "2024-01-15"
    y: float   # quantite vendue

class PredictRequest(BaseModel):
    product_id: int
    store_id:   int
    horizon:    int = 30
    model:      str = "sarima"
    history:    List[SalePoint]

class PredictionPoint(BaseModel):
    ds:         str
    yhat:       float
    yhat_lower: float
    yhat_upper: float
    model:      str

class PredictResponse(BaseModel):
    product_id:  int
    store_id:    int
    predictions: List[PredictionPoint]


# -- Endpoint principal ------------------------------------------------------
@app.post("/predict", response_model=PredictResponse)
def predict(req: PredictRequest, _=Depends(verify_token)):
    if len(req.history) < 7:
        raise HTTPException(
            status_code=422,
            detail="Historique insuffisant (minimum 7 jours requis)"
        )

    predictions = predict_sarima(req)

    return PredictResponse(
        product_id=req.product_id,
        store_id=req.store_id,
        predictions=predictions
    )


def predict_sarima(req: PredictRequest) -> List[PredictionPoint]:
    """
    Prediction SARIMA via statsmodels.
    Compatible Python 3.14+, pas de compilation C requise.
    Gestion automatique de la saisonnalite hebdomadaire.
    """
    from statsmodels.tsa.statespace.sarimax import SARIMAX
    from datetime import date, timedelta

    # Construire la serie temporelle
    df = pd.DataFrame([{"ds": p.ds, "y": p.y} for p in req.history])
    df["ds"] = pd.to_datetime(df["ds"])
    df = df.sort_values("ds").set_index("ds")
    df = df.asfreq("D", fill_value=df["y"].mean())  # combler les trous

    values = df["y"].values
    n = len(values)

    # Choisir le modele selon la quantite de donnees disponibles
    if n >= 14:
        # SARIMA avec saisonnalite hebdomadaire (7 jours)
        order         = (1, 1, 1)
        seasonal_order = (1, 0, 1, 7)
    else:
        # ARIMA simple si peu de donnees
        order         = (1, 1, 0)
        seasonal_order = (0, 0, 0, 0)

    try:
        model = SARIMAX(
            values,
            order=order,
            seasonal_order=seasonal_order,
            enforce_stationarity=False,
            enforce_invertibility=False
        )
        result = model.fit(disp=False, maxiter=50)

        # Generer les predictions avec intervalles de confiance
        forecast = result.get_forecast(steps=req.horizon)
        mean     = forecast.predicted_mean
        conf_int = forecast.conf_int(alpha=0.20)  # intervalle 80%

        predictions = []
        last_date = df.index[-1].date()

        for i in range(req.horizon):
            target_date = last_date + timedelta(days=i + 1)
            yhat        = max(0.0, float(mean[i]))
            yhat_lower  = max(0.0, float(conf_int[i, 0]))
            yhat_upper  = max(0.0, float(conf_int[i, 1]))

            predictions.append(PredictionPoint(
                ds=str(target_date),
                yhat=round(yhat, 3),
                yhat_lower=round(yhat_lower, 3),
                yhat_upper=round(yhat_upper, 3),
                model="sarima"
            ))

        return predictions

    except Exception as e:
        # Fallback : moyenne mobile si SARIMA echoue
        return fallback_moving_average(values, req.horizon, df.index[-1].date())


def fallback_moving_average(values: np.ndarray, horizon: int, last_date) -> List[PredictionPoint]:
    """
    Moyenne mobile sur 14 jours comme filet de securite.
    Ajoute une legere saisonnalite simulee.
    """
    from datetime import timedelta

    window = min(14, len(values))
    avg    = float(np.mean(values[-window:]))
    std    = float(np.std(values[-window:])) or avg * 0.15

    predictions = []
    for i in range(1, horizon + 1):
        target = last_date + timedelta(days=i)
        # Legere variation hebdomadaire (weekend/semaine)
        factor = 1.0 + np.sin(i / 7 * np.pi) * 0.15
        yhat   = max(0.0, avg * factor)

        predictions.append(PredictionPoint(
            ds=str(target),
            yhat=round(yhat, 3),
            yhat_lower=round(max(0.0, yhat - std * 0.5), 3),
            yhat_upper=round(yhat + std * 0.5, 3),
            model="moving_average"
        ))

    return predictions


# -- Health check ------------------------------------------------------------
@app.get("/health")
def health():
    return {
        "status": "ok",
        "service": "Ante Gaspi AI",
        "version": "2.0.0",
        "model": "SARIMA (statsmodels)",
        "python_compatible": "3.10+"
    }


# -- Test sans auth (pour verifier que le serveur tourne) --------------------
@app.get("/ping")
def ping():
    return {"ping": "pong"}
