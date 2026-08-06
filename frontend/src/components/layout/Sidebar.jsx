import {
  FaHome,
  FaExclamationTriangle,
  FaClipboardList,
  FaUser,
  FaSignOutAlt,
  FaBolt,
} from "react-icons/fa";

import { NavLink } from "react-router-dom";  

function Sidebar() {
  return (
    <aside className="w-72 min-h-screen bg-red-700 text-white flex flex-col">

      {/* Logo */}
      <div className="flex items-center gap-3 p-6 border-b border-red-600">

        <div className="w-12 h-12 rounded-full bg-white flex items-center justify-center text-red-700 text-xl">
          <FaBolt />
        </div>

        <div>
          <h1 className="font-bold text-2xl">
            GridAlert
          </h1>

          <p className="text-red-200 text-sm">
            Dashboard Client
          </p>
        </div>

      </div>

      {/* Menu */}
      <nav className="flex-1 mt-8 px-4">

        <NavLink
          to="/dashboard"
          end
          className={({ isActive }) =>
            `flex items-center gap-3 px-4 py-3 rounded-xl mb-3 transition ${
              isActive
                ? "bg-white text-red-700 font-semibold"
                : "hover:bg-red-600"
            }`
          }
        >
          <FaHome />
          Tableau de bord
        </NavLink>

        <NavLink 
          to="/dashboard/declarer"
          className={({ isActive }) =>
            `flex items-center gap-3 px-4 py-3 rounded-xl mb-3 transition ${
              isActive
                ? "bg-white text-red-700 font-semibold"
                : "hover:bg-red-600"
            }`
          }
        >
          <FaExclamationTriangle />
          Déclarer un incident
        </NavLink>

        <NavLink
          to="/dashboard/incidents"
          className={({ isActive }) =>
            `flex items-center gap-3 px-4 py-3 rounded-xl mb-3 transition ${
              isActive
                ? "bg-white text-red-700 font-semibold"
                : "hover:bg-red-600"
            }`
          }
        >
          <FaClipboardList />
          Mes incidents
        </NavLink>

        <NavLink
          to="/dashboard/profil"
          className={({ isActive }) =>
            `flex items-center gap-3 px-4 py-3 rounded-xl mb-3 transition ${
              isActive
                ? "bg-white text-red-700 font-semibold"
                : "hover:bg-red-600"
            }`
          }
        >
          <FaUser />
          Mon profil
        </NavLink>

      </nav>

      {/* Déconnexion */}
      <div className="p-4 border-t border-red-600">

        <button className="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-600 transition">

          <FaSignOutAlt />

          Déconnexion

        </button>

      </div>

    </aside>
  );
}

export default Sidebar;