// src/pages/Login.jsx
import { useState } from "react";
import { useNavigate } from "react-router-dom";
import axios from "axios";

export default function Login() {
  const [user, setUser] = useState("");
  const [pwd, setPwd] = useState("");
  const navigate = useNavigate();

  const handleLogin = async (e) => {
    e.preventDefault();
    try {
      const res = await axios.post("http://localhost:3000/api/auth/login", {
        usuario: user,
        password: pwd
      });
      // guarda el token que devuelve el backend
      localStorage.setItem("token", res.data.token);
      navigate("/"); // redirige al dashboard
    } catch (err) {
      alert("Credenciales inválidas");
    }
  };

  return (
    <div className="flex items-center justify-center h-screen bg-neutral">
      <form onSubmit={handleLogin} className="bg-white shadow-md rounded p-8 w-96">
        <h1 className="text-primary text-2xl mb-6 font-bold">IMECO Login</h1>
        <input
          type="text"
          placeholder="Usuario"
          value={user}
          onChange={(e) => setUser(e.target.value)}
          className="border p-2 w-full mb-4"
        />
        <input
          type="password"
          placeholder="Contraseña"
          value={pwd}
          onChange={(e) => setPwd(e.target.value)}
          className="border p-2 w-full mb-4"
        />
        <button type="submit" className="btn btn-primary w-full">
          Entrar
        </button>
      </form>
    </div>
  );
}
