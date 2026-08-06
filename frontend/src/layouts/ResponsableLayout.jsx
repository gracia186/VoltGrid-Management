import { Outlet } from "react-router-dom";
import SidebarResponsable from "../components/responsable/SidebarResponsable";
import Topbar from "../components/layout/Topbar";

function ResponsableLayout() {
  return (
    <div className="flex min-h-screen bg-gray-100">

      <SidebarResponsable />

      <div className="flex-1 flex flex-col">
        <Topbar />
        <main className="flex-1 p-8">
          <Outlet />
        </main>
      </div>

    </div>
  );
}

export default ResponsableLayout;