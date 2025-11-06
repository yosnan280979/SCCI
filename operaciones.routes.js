// src/routes/operaciones.routes.js
const router = require("express").Router();
const protect = require("../middlewares/auth");
const crud = require("../controllers/crud.controller");
const { Solicitudes, DatosSOE, Contrato, NomencladorMonedas } = require("../models");

// Solicitudes
router.get("/solicitudes", protect, crud.list(Solicitudes));
router.get("/solicitudes/:id", protect, crud.get(Solicitudes));
router.post("/solicitudes", protect, crud.create(Solicitudes));
router.put("/solicitudes/:id", protect, crud.update(Solicitudes));
router.delete("/solicitudes/:id", protect, crud.remove(Solicitudes));

// Datos SOE, incluyendo contrato y moneda
router.get("/soe", protect, async (req, res) => {
  const data = await DatosSOE.findAll({
    include: [
      { model: Contrato, as: "ctto" },
      { model: NomencladorMonedas, as: "moneda" }
    ]
  });
  res.json(data);
});

module.exports = router;
