// src/models/index.js
const fs = require("fs");
const path = require("path");
const { Sequelize } = require("sequelize");

// Ajusta con tus credenciales reales de MariaDB
const sequelize = new Sequelize("scci", "root", "I* 1m3c0 *", {
  host: "localhost",
  dialect: "mariadb",
  logging: false
});

const db = {};

// Cargar automáticamente todos los modelos en la carpeta actual
fs.readdirSync(__dirname)
  .filter(file => file.endsWith(".js") && file !== "index.js")
  .forEach(file => {
    const model = require(path.join(__dirname, file))(sequelize, Sequelize.DataTypes);
    db[model.name] = model;
  });

// Configurar asociaciones si los modelos las definen
Object.keys(db).forEach(modelName => {
  if (db[modelName].associate) {
    db[modelName].associate(db);
  }
});

db.sequelize = sequelize;
db.Sequelize = Sequelize;

module.exports = db;
