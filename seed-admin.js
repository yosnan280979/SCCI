// backend/scripts/seed-admin.js
const bcrypt = require("bcryptjs");
const { Sequelize, DataTypes } = require("sequelize");

const sequelize = new Sequelize("scci_db", "root", "tu_password", {
  host: "localhost",
  dialect: "mariadb"
});

const Usuario = sequelize.define("Usuario", {
  usuario: DataTypes.STRING,
  password: DataTypes.STRING
}, {
  tableName: "NomencladorUsuarios",
  timestamps: false
});

async function seedAdmin() {
  await sequelize.authenticate();
  const hash = await bcrypt.hash("Pfs3ns3234", 10);

  const [user, created] = await Usuario.findOrCreate({
    where: { usuario: "administrador" },
    defaults: { password: hash }
  });

  console.log(created ? "? Usuario administrador creado" : "?? Usuario administrador ya existe");
  await sequelize.close();
}

seedAdmin();
