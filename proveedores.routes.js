const router = require("express").Router();
const crud = require("../controllers/crud.controller");
const { Proveedor } = require("../models"); // ?? importación desde index.js

// Listar todos los proveedores
router.get("/", crud.list(Proveedor));

// Obtener un proveedor por PK (IdProveedor)
router.get("/:IdProveedor", crud.get(Proveedor));

// Crear un nuevo proveedor
router.post("/", crud.create(Proveedor));

// Actualizar un proveedor existente
router.put("/:IdProveedor", crud.update(Proveedor));

// Eliminar un proveedor
router.delete("/:IdProveedor", crud.remove(Proveedor));

module.exports = router;
