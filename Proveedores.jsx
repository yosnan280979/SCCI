// src/pages/Proveedores.jsx
import { useEffect, useState } from "react";
import api from "../api/client";

export default function Proveedores() {
  const [items, setItems] = useState([]);

  useEffect(() => {
    (async () => {
      const { data } = await api.get("/proveedores");
      setItems(data);
    })();
  }, []);

  return (
    <div>
      <h2 className="text-xl font-semibold mb-3">Proveedores</h2>
      <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
        {items.map((p) => (
          <div key={p.id} className="bg-white shadow rounded p-3">
            <div className="font-bold">{p.nombre}</div>
            <div className="text-sm text-gray-600">{p.email || "Sin email"} • {p.telefono || "Sin teléfono"}</div>
            <div className="text-xs text-gray-500 mt-1">Estado: {p.estado || "N/A"}</div>
          </div>
        ))}
      </div>
    </div>
  );
}
