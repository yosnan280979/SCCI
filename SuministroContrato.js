// src/models/SuministroContrato.js
module.exports = (sequelize, DataTypes) => {
  const SuministroContrato = sequelize.define("SuministroContrato", {
    IdCttosuministro: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Cttosuministro" },
    NoCttoSuministro: { type: DataTypes.STRING(50), field: "No Ctto Suministro" },
    IdCliente: { type: DataTypes.INTEGER, field: "Id Cliente" },
    Descripcion: { type: DataTypes.STRING(150), field: "Descripcion" },
    IdProveedor: { type: DataTypes.INTEGER, field: "Id Proveedor" }
  }, {
    tableName: "Contratos Suministro",
    timestamps: false
  });

  SuministroContrato.associate = (models) => {
    // ?? Aquí models.Proveedor debe existir y ser un Sequelize.Model
    if (models.Proveedor) {
      SuministroContrato.belongsTo(models.Proveedor, { foreignKey: "Id Proveedor" });
    }
    if (models.NomencladorClientes) {
      SuministroContrato.belongsTo(models.NomencladorClientes, { foreignKey: "Id Cliente" });
    }
  };

  return SuministroContrato;
};
