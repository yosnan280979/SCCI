// src/models/Proveedor.js
module.exports = (sequelize, DataTypes) => {
  const Proveedor = sequelize.define("Proveedor", {
    IdProveedor: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Proveedor" },
    Proveedor: { type: DataTypes.STRING(80), field: "Proveedor" },
    pais_id: { type: DataTypes.INTEGER, field: "País" },
    Activo: { type: DataTypes.BOOLEAN, field: "Activo" }
  }, {
    tableName: "Nomenclador Proveedores",
    timestamps: false
  });

  Proveedor.associate = (models) => {
    Proveedor.belongsTo(models.Pais, { foreignKey: "pais_id" });
    Proveedor.hasMany(models.SuministroContrato, { foreignKey: "Id Proveedor" });
  };

  return Proveedor;
};
