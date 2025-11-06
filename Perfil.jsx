// src/pages/Perfil.jsx (cambiar contraseña)
import { useState } from "react";
import api from "../api/client";

export default function Perfil() {
  const [oldPassword, setOld] = useState("");
  const [newPassword, setNew] = useState("");
  const [msg, setMsg] = useState("");

  const submit = async () => {
    setMsg("");
    try {
      await api.post("/auth/change-password", { oldPassword, newPassword });
      setMsg("Contraseña actualizada");
      setOld(""); setNew("");
    } catch {
      setMsg("Error al actualizar la contraseña");
    }
  };

  return (
    <div className="max-w-md">
      <h2 className="text-xl font-semibold mb-3">Cambiar contraseña</h2>
      <input className="border p-2 w-full mb-2" type="password" placeholder="Contraseña actual" value={oldPassword} onChange={(e)=>setOld(e.target.value)} />
      <input className="border p-2 w-full mb-2" type="password" placeholder="Nueva contraseña" value={newPassword} onChange={(e)=>setNew(e.target.value)} />
      <button onClick={submit} className="bg-imecoAccent text-white px-4 py-2 rounded">Guardar</button>
      {msg && <div className="text-sm mt-2">{msg}</div>}
    </div>
  );
}
