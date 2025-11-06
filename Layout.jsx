import { Outlet, useNavigate } from "react-router-dom";

export default function Layout() {
  const navigate = useNavigate();

  const handleLogout = () => {
    localStorage.removeItem("token"); // borra JWT
    navigate("/login"); // redirige al login
  };

  return (
    <div className="flex h-screen bg-neutral">
      {/* Sidebar */}
      <aside className="w-64 bg-secondary text-white flex flex-col">
        <div className="p-4 font-bold text-lg text-primary">IMECO</div>
        <nav className="flex-1">
          <ul>
            <li className="px-4 py-2 hover:bg-accent cursor-pointer" onClick={() => navigate("/")}>Dashboard</li>
            <li className="px-4 py-2 hover:bg-accent cursor-pointer" onClick={() => navigate("/proveedores")}>Proveedores</li>
            <li className="px-4 py-2 hover:bg-accent cursor-pointer" onClick={() => navigate("/perfil")}>Perfil</li>
            <li className="px-4 py-2 hover:bg-accent cursor-pointer" onClick={() => navigate("/nomencladores/monedas")}>Monedas</li>
            <li className="px-4 py-2 hover:bg-accent cursor-pointer" onClick={() => navigate("/operaciones/solicitudes")}>Solicitudes</li>
          </ul>
        </nav>
        <button
          onClick={handleLogout}
          className="m-4 bg-primary text-white py-2 px-4 rounded hover:bg-red-700"
        >
          Salir
        </button>
      </aside>

      {/* Main content */}
      <div className="flex-1 flex flex-col">
        {/* Navbar */}
        <header className="bg-primary text-white p-4 flex justify-between items-center">
          <h1 className="text-xl font-semibold">Panel de Control</h1>
          <span className="italic">Bienvenido, Yosnan</span>
        </header>

        {/* Content */}
        <main className="flex-1 p-6 overflow-y-auto">
          <Outlet />
        </main>
      </div>
    </div>
  );
}
