// src/components/ListPage.jsx (componente CRUD genérico)
import { useEffect, useState } from "react";
import api from "../api/client";

export default function ListPage({ title, endpoint }) {
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(true);

  const load = async () => {
    setLoading(true);
    const { data } = await api.get(endpoint);
    setItems(data);
    setLoading(false);
  };

  useEffect(() => { load(); }, [endpoint]);

  return (
    <div>
      <h2 className="text-xl font-semibold mb-3">{title}</h2>
      {loading ? (
        <div>Cargando...</div>
      ) : (
        <div className="bg-white shadow rounded">
          <table className="min-w-full text-sm">
            <thead>
              <tr className="bg-gray-100">
                <th className="p-2 text-left">#</th>
                <th className="p-2 text-left">Datos</th>
              </tr>
            </thead>
            <tbody>
              {items.map((row, i) => (
                <tr key={i} className="border-t">
                  <td className="p-2">{i + 1}</td>
                  <td className="p-2">{JSON.stringify(row)}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}
