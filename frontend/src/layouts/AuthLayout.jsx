import { Outlet } from "react-router-dom";
import { FaBolt, FaUsers, FaMapMarkerAlt, FaCheckCircle } from "react-icons/fa";

function AuthLayout() {
  return (
    <div className="min-h-screen grid grid-cols-2">

      {/* Partie gauche */}
      <div className="relative bg-red-700 text-white overflow-hidden">

        {/* Image de fond */}
        <div
          className="absolute inset-0 bg-center bg-cover opacity-15"
          style={{
            backgroundImage: "url('/images/intervention.jpg')",
          }}
        ></div>

        {/* Contenu */}
        <div className="relative z-10 flex flex-col justify-center h-full px-16">

          {/* Logo */}
          <div className="flex items-center gap-3 mb-10">

            <div className="w-14 h-14 rounded-full bg-white flex items-center justify-center text-red-700 text-2xl">
              <FaBolt />
            </div>

            <h1 className="text-4xl font-bold">
              GridAlert
            </h1>

          </div>

          <h2 className="text-5xl font-bold leading-tight">
            Une réponse plus rapide aux incidents électriques.
          </h2>

          <p className="mt-8 text-xl text-red-100 leading-8">
            Signalez une panne, suivez son évolution et collaborez
            efficacement avec les équipes techniques grâce à GridAlert.
          </p>

          {/* Statistiques */}
          <div className="grid grid-cols-3 gap-5 mt-14">

            <div className="bg-white/10 backdrop-blur rounded-2xl p-5">
              <FaBolt className="text-2xl mb-3" />
              <h3 className="text-3xl font-bold">520</h3>
              <p className="text-red-100">Incidents</p>
            </div>

            <div className="bg-white/10 backdrop-blur rounded-2xl p-5">
              <FaUsers className="text-2xl mb-3" />
              <h3 className="text-3xl font-bold">85</h3>
              <p className="text-red-100">Techniciens</p>
            </div>

            <div className="bg-white/10 backdrop-blur rounded-2xl p-5">
              <FaCheckCircle className="text-2xl mb-3" />
              <h3 className="text-3xl font-bold">96%</h3>
              <p className="text-red-100">Résolus</p>
            </div>

          </div>

        </div>

      </div>

      {/* Partie droite */}
      <div className="bg-gray-100 flex items-center justify-center p-10">

        <Outlet />

      </div>

    </div>
  );
}

export default AuthLayout;