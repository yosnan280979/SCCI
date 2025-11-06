// src/controllers/crud.controller.js

// Función auxiliar para obtener la PK real del modelo
function getPrimaryKey(Model) {
  const pk = Object.keys(Model.primaryKeys)[0];
  return pk || "id"; // fallback a "id" si no hay PK definida
}

exports.list = (Model, include = []) => async (req, res) => {
  try {
    const data = await Model.findAll({ include });
    res.json(data);
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: "Error en el servidor" });
  }
};

exports.get = (Model) => async (req, res) => {
  try {
    const pk = getPrimaryKey(Model);
    const keyValue = req.params[pk]; // usa el nombre real de la PK
    const item = await Model.findByPk(keyValue);
    if (!item) return res.status(404).json({ error: "No encontrado" });
    res.json(item);
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: "Error en el servidor" });
  }
};

exports.create = (Model) => async (req, res) => {
  try {
    const created = await Model.create(req.body);
    res.json(created);
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: "Error en el servidor" });
  }
};

exports.update = (Model) => async (req, res) => {
  try {
    const pk = getPrimaryKey(Model);
    const keyValue = req.params[pk];
    const item = await Model.findByPk(keyValue);
    if (!item) return res.status(404).json({ error: "No encontrado" });
    await item.update(req.body);
    res.json(item);
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: "Error en el servidor" });
  }
};

exports.remove = (Model) => async (req, res) => {
  try {
    const pk = getPrimaryKey(Model);
    const keyValue = req.params[pk];
    const item = await Model.findByPk(keyValue);
    if (!item) return res.status(404).json({ error: "No encontrado" });
    await item.destroy();
    res.json({ ok: true });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: "Error en el servidor" });
  }
};
