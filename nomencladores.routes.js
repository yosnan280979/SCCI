// src/routes/nomencladores.routes.js
const router = require("express").Router();
const protect = require("../middlewares/auth");
const crud = require("../controllers/crud.controller");
const {
  NomencladorMonedas,
  NomencladorMomentosSOE,
  NomencladorLineasCredito,
  NomencladorFuentesFinan,
  NomencladorPaisesLegacy
} = require("../models");

// Monedas
router.get("/monedas", protect, crud.list(NomencladorMonedas));
router.get("/monedas/:id", protect, crud.get(NomencladorMonedas));
router.post("/monedas", protect, crud.create(NomencladorMonedas));
router.put("/monedas/:id", protect, crud.update(NomencladorMonedas));
router.delete("/monedas/:id", protect, crud.remove(NomencladorMonedas));

// Momentos SOE
router.get("/momentos-soe", protect, crud.list(NomencladorMomentosSOE));
router.get("/momentos-soe/:id", protect, crud.get(NomencladorMomentosSOE));
router.post("/momentos-soe", protect, crud.create(NomencladorMomentosSOE));
router.put("/momentos-soe/:id", protect, crud.update(NomencladorMomentosSOE));
router.delete("/momentos-soe/:id", protect, crud.remove(NomencladorMomentosSOE));

// Líneas de Crédito
router.get("/lineas-credito", protect, crud.list(NomencladorLineasCredito));
router.get("/lineas-credito/:id", protect, crud.get(NomencladorLineasCredito));
router.post("/lineas-credito", protect, crud.create(NomencladorLineasCredito));
router.put("/lineas-credito/:id", protect, crud.update(NomencladorLineasCredito));
router.delete("/lineas-credito/:id", protect, crud.remove(NomencladorLineasCredito));

// Fuentes de Financiamiento
router.get("/fuentes-finan", protect, crud.list(NomencladorFuentesFinan));
router.get("/fuentes-finan/:id", protect, crud.get(NomencladorFuentesFinan));
router.post("/fuentes-finan", protect, crud.create(NomencladorFuentesFinan));
router.put("/fuentes-finan/:id", protect, crud.update(NomencladorFuentesFinan));
router.delete("/fuentes-finan/:id", protect, crud.remove(NomencladorFuentesFinan));

// Paises (legacy)
router.get("/paises-legacy", protect, crud.list(NomencladorPaisesLegacy));
router.get("/paises-legacy/:id", protect, crud.get(NomencladorPaisesLegacy));

module.exports = router;
