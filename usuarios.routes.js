// src/routes/usuarios.routes.js
const router = require("express").Router();
const crud = require("../controllers/crud.controller");
const Usuario = require("../models/usuario");

// Sequelize sabe que la PK es "Usuario" porque la definiste en el modelo
router.get("/", crud.list(Usuario));
router.get("/:Usuario", crud.get(Usuario));
router.post("/", crud.create(Usuario));
router.put("/:Usuario", crud.update(Usuario));
router.delete("/:Usuario", crud.remove(Usuario));

module.exports = router;
