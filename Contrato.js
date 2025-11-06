module.exports = (sequelize, DataTypes) => {
  const Contrato = sequelize.define("Contrato", {
    IdCtto: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Ctto" },
    IdProveedor: { type: DataTypes.INTEGER, field: "Id Proveedor" },
    NoCtto: { type: DataTypes.STRING(50), field: "No Ctto" },
    IdMoneda: { type: DataTypes.INTEGER, field: "Id Moneda" },
    ValorCttoMonProv: { type: DataTypes.DOUBLE, field: "Valor Ctto Mon Prov" },
    ValorCttoCUC: { type: DataTypes.DOUBLE, field: "Valor Ctto CUC" },
    FormaDePago: { type: DataTypes.STRING(50), field: "Forma de Pago" },
    Concluido: { type: DataTypes.BOOLEAN, allowNull: false, defaultValue: false, field: "Concluido" },
    Cancelado: { type: DataTypes.BOOLEAN, allowNull: false, defaultValue: false, field: "Cancelado" }
  }, {
    tableName: "Contratos",
    timestamps: false
  });

  Contrato.associate = (models) => {
    Contrato.belongsTo(models.Proveedor, { foreignKey: "Id Proveedor" });
    Contrato.belongsTo(models.NomencladorMonedas, { foreignKey: "Id Moneda" });
  };

  return Contrato;
};
