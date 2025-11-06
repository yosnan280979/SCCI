require("dotenv").config();
const { Usuario, TipoUsuario, Area } = require("../models");
const { hashPWD } = require("../utils/crypto");

(async () => {
  try {
    // Verifica conexión
    await Usuario.sequelize.authenticate();

    // Asegura que las tablas estén sincronizadas (solo crea si no existen)
    await TipoUsuario.sync();
    await Area.sync();
    await Usuario.sync();

    // Crear tipo de usuario "Administrador" si no existe
    const [adminType] = await TipoUsuario.findOrCreate({
      where: { Id_Tipo_Usuario: 1 },
      defaults: {
        Id_Tipo_Usuario: 1,
        Tipo_Usuario: "Administrador"
      }
    });

    // Crear área "General" si no existe
    const [areaDefault] = await Area.findOrCreate({
      where: { Id_Area: 1 },
      defaults: {
        Id_Area: 1,
        Area: "General"
      }
    });

    // Crear usuario administrador si no existe
    const adminUser = await Usuario.findOne({ where: { Usuario: "administrador" } });
    if (!adminUser) {
      await Usuario.create({
        Usuario: "administrador",
        PWD: hashPWD("Pfs3ns3234"), // asegúrate que la columna PWD sea VARCHAR(255)
        Id_Tipo_Usuario: adminType.Id_Tipo_Usuario,
        Id_Area: areaDefault.Id_Area,
        Nombre_Completo: "Administrador del sitio"
      });
      console.log("? Usuario administrador creado");
    } else {
      console.log("?? Usuario administrador ya existe");
    }

    console.log("? Init OK");
    process.exit(0);
  } catch (e) {
    console.error("? Init error:", e.message);
    process.exit(1);
  }
})();
