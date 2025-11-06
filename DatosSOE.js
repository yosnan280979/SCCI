module.exports = (sequelize, DataTypes) => {
  const DatosSOE = sequelize.define("DatosSOE", {
    IdSOE: { type: DataTypes.INTEGER, primaryKey: true, field: "Id SOE" },
    IdCtto: { type: DataTypes.INTEGER, field: "Id Ctto" },
    IdSolicitud: { type: DataTypes.INTEGER, field: "Id Solicitud" },
    IdMoneda: { type: DataTypes.INTEGER, field: "Id Moneda" },
    IdMomentoSOE: { type: DataTypes.INTEGER, field: "Id MomentoSOE" },
    ValorMercancia: { type: DataTypes.DOUBLE, field: "Valor Mercancia" },
    ValorCttoCUC: { type: DataTypes.DOUBLE, field: "Valor Ctto CUC" }
  }, {
    tableName: "Datos SOE",
    timestamps: false
  });

  DatosSOE.associate = (models) => {
    DatosSOE.belongsTo(models.Contrato, { foreignKey: "Id Ctto" });
    DatosSOE.belongsTo(models.Solicitudes, { foreignKey: "Id Solicitud" });
    DatosSOE.belongsTo(models.NomencladorMonedas, { foreignKey: "Id Moneda" });
    DatosSOE.belongsTo(models.NomencladorMomentosSOE, { foreignKey: "Id MomentoSOE" });
  };

  return DatosSOE;
};
