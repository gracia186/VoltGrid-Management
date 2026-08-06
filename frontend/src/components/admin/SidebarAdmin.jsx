import {
  FaHome,
  FaUsers,
  FaUserCog,
  FaExclamationTriangle,
  FaHardHat,
  FaUser,
  FaSignOutAlt,
  FaBolt,
} from "react-icons/fa";

import { NavLink } from "react-router-dom";

function SidebarAdmin() {
  return (
    <aside className="w-72 min-h-screen bg-red-700 text-white flex flex-col">

      <div className="flex items-center gap-3 p-6 border-b border-red-600">
        <div className="w-12 h-12 rounded-full bg-white flex items-center justify-center text-red-700 text-xl">
          <FaBolt />
        </div>
        <div>
          <h1 className="font-bold text-2xl">GridAlert</h1>
          <p className="text-red-200 text-sm">Administrateur</p>
        </div>
      </div>

      <nav className="flex-1 mt-8 px-4">

        <NavLink
          to="/admin"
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
          to="/admin/utilisateurs"
          className={({ isActive }) =>
            `flex items-center gap-3 px-4 py-3 rounded-xl mb-3 transition ${
              isActive
                ? "bg-white text-red-700 font-semibold"
                : "hover:bg-red-600"
            }`
          }
        >
          <FaUsers />
          Utilisateurs
        </NavLink>

        <NavLink
          to="/admin/responsables"
          className={({ isActive }) =>
            `flex items-center gap-3 px-4 py-3 rounded-xl mb-3 transition ${
              isActive
                ? "bg-white text-red-700 font-semibold"
                : "hover:bg-red-600"
            }`
          }
        >
          <FaUserCog />
          Responsables techniques
        </NavLink>

        <NavLink
          to="/admin/techniciens"
          className={({ isActive }) =>
            `flex items-center gap-3 px-4 py-3 rounded-xl mb-3 transition ${
              isActive
                ? "bg-white text-red-700 font-semibold"
                : "hover:bg-red-600"
            }`
          }
        >
          <FaHardHat />
          Techniciens
        </NavLink>

        <NavLink
          to="/admin/incidents"
          className={({ isActive }) =>
            `flex items-center gap-3 px-4 py-3 rounded-xl mb-3 transition ${
              isActive
                ? "bg-white text-red-700 font-semibold"
                : "hover:bg-red-600"
            }`
          }
        >
          <FaExclamationTriangle />
          Incidents
        </NavLink>

        <NavLink
          to="/admin/profil"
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

      <div className="p-4 border-t border-red-600">
        <button className="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-600 transition">
          <FaSignOutAlt />
          Déconnexion
        </button>
      </div>

    </aside>
  );
}

export default SidebarAdmin;