// src/App.jsx
import { BrowserRouter, Routes, Route, Navigate } from "react-router-dom";
import Login from "./pages/Login";
import Dashboard from "./pages/Dashboard";
import Proveedores from "./pages/Proveedores";
import Perfil from "./pages/Perfil";
import Layout from "./components/Layout";
import ListPage from "./components/ListPage";

// Componente de ruta privada
const PrivateRoute = ({ children }) => {
  const token = localStorage.getItem("token");
  return token ? children : <Navigate to="/login" replace />;
};

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        {/* Login público */}
        <Route path="/login" element={<Login />} />

        {/* Rutas privadas con Layout */}
        <Route
          path="/"
          element={
            <PrivateRoute>
              <Layout />
            </PrivateRoute>
          }
        >
          <Route index element={<Dashboard />} />
          <Route path="proveedores" element={<Proveedores />} />
          <Route path="perfil" element={<Perfil />} />

          {/* Nomencladores */}
          <Route
            path="nomencladores/monedas"
            element={<ListPage title="Monedas" endpoint="/nomencladores/monedas" />}
          />
          <Route
            path="nomencladores/momentos-soe"
            element={<ListPage title="Momentos SOE" endpoint="/nomencladores/momentos-soe" />}
          />
          <Route
            path="nomencladores/lineas-credito"
            element={<ListPage title="Líneas de Crédito" endpoint="/nomencladores/lineas-credito" />}
          />
          <Route
            path="nomencladores/fuentes-finan"
            element={<ListPage title="Fuentes de Financiamiento" endpoint="/nomencladores/fuentes-finan" />}
          />

          {/* Operaciones */}
          <Route
            path="operaciones/solicitudes"
            element={<ListPage title="Solicitudes" endpoint="/operaciones/solicitudes" />}
          />
          <Route
            path="operaciones/soe"
            element={<ListPage title="Datos SOE" endpoint="/operaciones/soe" />}
          />
        </Route>
      </Routes>
    </BrowserRouter>
  );
}
