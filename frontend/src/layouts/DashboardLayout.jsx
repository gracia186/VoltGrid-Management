import { Outlet } from "react-router-dom";

import Sidebar from "../components/layout/Sidebar";
import Topbar from "../components/layout/Topbar";

function DashboardLayout() {
  return (
    <div className="flex min-h-screen bg-gray-100">

      {/* Barre latérale */}
      <Sidebar />

      {/* Contenu principal */}
      <div className="flex-1 flex flex-col">

        {/* Barre supérieure */}
        <Topbar />

        {/* Contenu des pages */}
        <main className="flex-1 p-8">
          <Outlet />
        </main>

      </div>

    </div>
  );
}

export default DashboardLayout;