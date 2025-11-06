// src/routes/crud.routes.js
const router = require("express").Router();
const protect = require("../middlewares/auth");
const { Pais } = require("../models");
const crud = require("../controllers/crud.controller");

router.get("/paises", protect, crud.list(Pais));
router.get("/paises/:id", protect, crud.get(Pais));
router.post("/paises", protect, crud.create(Pais));
router.put("/paises/:id", protect, crud.update(Pais));
router.delete("/paises/:id", protect, crud.remove(Pais));

module.exports = router;
