// src/models/NomencladorCentrosBalance.js
module.exports = (sequelize, DataTypes) => {
  const NomencladorCentrosBalance = sequelize.define("NomencladorCentrosBalance", {
    IdCentroBalnce: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Centro Balnce" },
    Nombre: { type: DataTypes.STRING(150), field: "Centro Balance" }
  }, { tableName: "Nomenclador Centros Balance", timestamps: false });

  return NomencladorCentrosBalance;
};

// src/models/NomencladorClasificacion.js
module.exports = (sequelize, DataTypes) => {
  const NomencladorClasificacion = sequelize.define("NomencladorClasificacion", {
    IdClasificacion: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Clasificacion" },
    Clasificacion: { type: DataTypes.STRING(150), field: "Clasificacion" }
  }, { tableName: "Nomenclador Clasificacion", timestamps: false });

  return NomencladorClasificacion;
};

// src/models/NomencladorEspecialistas.js
module.exports = (sequelize, DataTypes) => {
  const NomencladorEspecialistas = sequelize.define("NomencladorEspecialistas", {
    Idespecialista: { type: DataTypes.INTEGER, primaryKey: true, field: "Id especialista" },
    Nombre: { type: DataTypes.STRING(150), field: "Especialista" }
  }, { tableName: "Nomenclador Especialistas", timestamps: false });

  return NomencladorEspecialistas;
};

// src/models/NomencladorOSDE.js
module.exports = (sequelize, DataTypes) => {
  const NomencladorOSDE = sequelize.define("NomencladorOSDE", {
    IdOsde: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Osde" },
    OSDE: { type: DataTypes.STRING(150), field: "OSDE" }
  }, { tableName: "Nomenclador OSDE", timestamps: false });

  return NomencladorOSDE;
};

// src/models/NomencladorTipoOperacion.js
module.exports = (sequelize, DataTypes) => {
  const NomencladorTipoOperacion = sequelize.define("NomencladorTipoOperacion", {
    IdTipoOperacion: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Tipo Operacion" },
    TipoOperacion: { type: DataTypes.STRING(150), field: "Tipo Operacion" }
  }, { tableName: "Nomenclador Tipo Operacion", timestamps: false });

  return NomencladorTipoOperacion;
};

// src/models/NomencladorClientes.js
module.exports = (sequelize, DataTypes) => {
  const NomencladorClientes = sequelize.define("NomencladorClientes", {
    IdCliente: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Cliente" },
    Cliente: { type: DataTypes.STRING(150), field: "Cliente" }
  }, { tableName: "Nomenclador Clientes", timestamps: false });

  return NomencladorClientes;
};

// src/models/NomencladorDestinos.js
module.exports = (sequelize, DataTypes) => {
  const NomencladorDestinos = sequelize.define("NomencladorDestinos", {
    IdDestino: { type: DataTypes.INTEGER, primaryKey: true, field: "Id Destino" },
    Destino: { type: DataTypes.STRING(150), field: "Destino" }
  }, { tableName: "Nomenclador Destinos", timestamps: false });

  return NomencladorDestinos;
};

// src/models/DescripcionSolicitud.js
module.exports = (sequelize, DataTypes) => {
  const DescripcionSolicitud = sequelize.define("DescripcionSolicitud", {
    IdSolicitud: { type: DataTypes.INTEGER, field: "Id Solicitud" },
    Descripcion: { type: DataTypes.TEXT, field: "Descripcion" }
  }, { tableName: "Descripcion Solicitud", timestamps: false });

  DescripcionSolicitud.associate = (models) => {
    DescripcionSolicitud.belongsTo(models.Solicitudes, { foreignKey: "Id Solicitud" });
  };

  return DescripcionSolicitud;
};

// src/models/AsigPorSolic.js
module.exports = (sequelize, DataTypes) => {
  const AsigPorSolic = sequelize.define("AsigPorSolic", {
    IdSolicitud: { type: DataTypes.INTEGER, field: "Id Solicitud" },
    // otros campos de asignación...
  }, { tableName: "Asig por solic", timestamps: false });

  AsigPorSolic.associate = (models) => {
    AsigPorSolic.belongsTo(models.Solicitudes, { foreignKey: "Id Solicitud" });
  };

  return AsigPorSolic;
};

// src/models/SolicitudesProveedores.js
module.exports = (sequelize, DataTypes) => {
  const SolicitudesProveedores = sequelize.define("SolicitudesProveedores", {
    IdProveedor: { type: DataTypes.INTEGER, field: "Id Proveedor" },
    IdSolicitud: { type: DataTypes.INTEGER, field: "Id Solicitud" }
  }, { tableName: "Solicitudes Proveedores", timestamps: false });

  SolicitudesProveedores.associate = (models) => {
    SolicitudesProveedores.belongsTo(models.Proveedor, { foreignKey: "Id Proveedor" });
    SolicitudesProveedores.belongsTo(models.Solicitudes, { foreignKey: "Id Solicitud" });
  };

  return SolicitudesProveedores;
};

// src/models/SolCtto.js
module.exports = (sequelize, DataTypes) => {
  const SolCtto = sequelize.define("SolCtto", {
    IdCtto: { type: DataTypes.INTEGER, field: "Id Ctto" },
    IdSolicitud: { type: DataTypes.INTEGER, field: "Id Solicitud" }
  }, { tableName: "sol ctto", timestamps: false });

  SolCtto.associate = (models) => {
    SolCtto.belongsTo(models.Contrato, { foreignKey: "Id Ctto" });
    SolCtto.belongsTo(models.Solicitudes, { foreignKey: "Id Solicitud" });
  };

  return SolCtto;
};
