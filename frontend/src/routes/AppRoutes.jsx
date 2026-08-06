import { BrowserRouter, Routes, Route } from "react-router-dom";

import PublicLayout from "../layouts/PublicLayout";
import AuthLayout from "../layouts/AuthLayout";
import DashboardLayout from "../layouts/DashboardLayout";
import ResponsableLayout from "../layouts/ResponsableLayout";
import AdminLayout from "../layouts/AdminLayout";

import Home from "../pages/public/Home";
import Login from "../pages/public/Login";
import Register from "../pages/public/Register";
import ForgotPassword from "../pages/public/ForgotPassword";
import ResetPassword from "../pages/public/ResetPassword";

import ClientDashboard from "../pages/client/Dashboard";
import CreateIncident from "../pages/client/CreateIncident";
import MyIncidents from "../pages/client/MyIncidents";
import ClientIncidentDetails from "../pages/client/IncidentDetails";
import ClientProfile from "../pages/client/Profile";

import ResponsableDashboard from "../pages/responsable/Dashboard";
import ResponsableIncidents from "../pages/responsable/Incidents";
import ResponsableIncidentDetails from "../pages/responsable/IncidentDetails";
import Affectations from "../pages/responsable/Affectations";
import Interventions from "../pages/responsable/Interventions";
import Reports from "../pages/responsable/Reports";
import ResponsableProfile from "../pages/responsable/Profile";

import AdminDashboard from "../pages/admin/Dashboard";
import AdminIncidents from "../pages/admin/Incidents";
import Users from "../pages/admin/Users";
import Responsables from "../pages/admin/Responsables";
import Technicians from "../pages/admin/Technicians";
import AdminProfile from "../pages/admin/Profile";

import NotFound from "../pages/errors/NotFound";
import Forbidden from "../pages/errors/Forbidden";

function AppRoutes() {
  return (
    <BrowserRouter>

      <Routes>

        {/* Page d'accueil */}
        <Route path="/" element={<PublicLayout />}>
          <Route index element={<Home />} />
        </Route>

        {/* Authentification */}
        <Route element={<AuthLayout />}>
          <Route path="/connexion" element={<Login />} />
          <Route path="/inscription" element={<Register />} />
          <Route path="/mot-de-passe-oublie" element={<ForgotPassword />} />
          <Route path="/reinitialiser-mot-de-passe" element={<ResetPassword />} />
        </Route>

        {/* Espace client */}
        <Route path="/dashboard" element={<DashboardLayout />}>
          <Route index element={<ClientDashboard />} />
          <Route path="declarer" element={<CreateIncident />} />
          <Route path="incidents" element={<MyIncidents />} />
          <Route path="incident/:id" element={<ClientIncidentDetails />} />
          <Route path="profil" element={<ClientProfile />} />
        </Route>

        {/* Espace responsable technique */}
        <Route path="/responsable" element={<ResponsableLayout />}>
          <Route index element={<ResponsableDashboard />} />
          <Route path="incidents" element={<ResponsableIncidents />} />
          <Route path="incidents/:id" element={<ResponsableIncidentDetails />} />
          <Route path="affectations" element={<Affectations />} />
          <Route path="interventions" element={<Interventions />} />
          <Route path="fiches" element={<Reports />} />
          <Route path="profil" element={<ResponsableProfile />} />
        </Route>

        {/* Espace administrateur */}
        <Route path="/admin" element={<AdminLayout />}>
          <Route index element={<AdminDashboard />} />
          <Route path="incidents" element={<AdminIncidents />} />
          <Route path="utilisateurs" element={<Users />} />
          <Route path="responsables" element={<Responsables />} />
          <Route path="techniciens" element={<Technicians />} />
          <Route path="profil" element={<AdminProfile />} />
        </Route>

        {/* Erreurs */}
        <Route path="/403" element={<Forbidden />} />
        <Route path="*" element={<NotFound />} />

      </Routes>

    </BrowserRouter>
  );
}

export default AppRoutes;