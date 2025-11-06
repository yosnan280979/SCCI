// src/components/Sidebar.jsx
import { useState } from "react";
import { NavLink } from "react-router-dom";

const Group = ({ title, children }) => {
  const [open, setOpen] = useState(false);
  return (
    <div className="mb-2">
      <button className="w-full text-left py-2 px-3 bg-imecoGray text-white" onClick={() => setOpen(!open)}>
        {title}
      </button>
      {open && <div className="bg-white text-gray-800">{children}</div>}
    </div>
  );
};

export default function Sidebar() {
  return (
    <aside className="w-72 bg-gray-800 text-white min-h-screen p-4">
      <img src="/logo.png" alt="IMECO" className="w-24 mb-3" />
      <div className="text-xs text-gray-300 mb-4">IMPORTADORA Y EXPORTADORA DE LA CONSTRUCCIÓN</div>

      // src/components/Sidebar.jsx (amplía menús)
<Group title="Nomencladores">
  <ul className="pl-3 py-2 space-y-1">
    <li><NavLink to="/nomencladores/monedas">Monedas</NavLink></li>
    <li><NavLink to="/nomencladores/momentos-soe">Momentos SOE</NavLink></li>
    <li><NavLink to="/nomencladores/lineas-credito">Líneas de Crédito</NavLink></li>
    <li><NavLink to="/nomencladores/fuentes-finan">Fuentes Financiamiento</NavLink></li>
  </ul>
</Group>

<Group title="Actualizar">
  <ul className="pl-3 py-2 space-y-1">
    <li><NavLink to="/operaciones/solicitudes">Solicitudes</NavLink></li>
    {/* Agrega: Contratos, SOE, etc */}
  </ul>
</Group>

<Group title="Consultas">
  <ul className="pl-3 py-2 space-y-1">
    <li><NavLink to="/operaciones/soe">Control del SOE</NavLink></li>
    {/* otras consultas */}
  </ul>
</Group>

      <Group title="Informes">
        <ul className="pl-3 py-2 space-y-1">
          <li><NavLink to="/informes/operaciones-comerciales">Operaciones Comerciales</NavLink></li>
          <li><NavLink to="/informes/estados">Informes de Estados</NavLink></li>
        </ul>
      </Group>

      <div className="mt-6">
        <NavLink to="/perfil" className="text-sm underline">Cambiar contraseña</NavLink>
      </div>
    </aside>
  );
}
