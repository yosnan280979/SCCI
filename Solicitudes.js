// src/models/Solicitudes.js
module.exports = (sequelize, DataTypes) => {
  const Solicitudes = sequelize.define("Solicitudes", {
    IdSolicitud: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Solicitud" },
    NoSolicitud: { type: DataTypes.INTEGER, field: "No Solicitud" },
    FechaSolicitud: { type: DataTypes.DATE, field: "Fecha Solicitud" },
    Descripcion: { type: DataTypes.STRING(255), field: "Decripción Solicitud" },
    IdEspecialista: { type: DataTypes.INTEGER, field: "Id Especialista" },
    IdCentroBalance: { type: DataTypes.INTEGER, field: "Id Centro Balance" },
    IdOSDE: { type: DataTypes.INTEGER, field: "Id OSDE" },
    IdCliente: { type: DataTypes.INTEGER, field: "Id Cliente" },
    IdDestino: { type: DataTypes.INTEGER, field: "Id Destino" },
    IdClasificacion: { type: DataTypes.INTEGER, field: "Id Clasificacion" },
    IdTipoOperacion: { type: DataTypes.INTEGER, field: "Id Tipo Operacion" },
    IdLineaCredito: { type: DataTypes.INTEGER, field: "Id Linea Credito" },
    IdFuenteFinan: { type: DataTypes.INTEGER, field: "Id Fuentefinan" },
    IdTipoProdG: { type: DataTypes.INTEGER, field: "Id Tipo prodg" },
    anioSol: { type: DataTypes.INTEGER, field: "añosol" } // ?? nombre JS limpio, mapeado al campo real
  }, {
    tableName: "Solicitudes",
    timestamps: false
  });

  return Solicitudes;
};
