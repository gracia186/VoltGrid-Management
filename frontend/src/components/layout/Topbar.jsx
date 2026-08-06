import { FaBell, FaSearch } from "react-icons/fa";

function Topbar() {
  return (
    <header className="h-20 bg-white shadow-sm flex items-center justify-between px-8">

      {/* Partie gauche */}
      <div>

        <h1 className="text-3xl font-bold text-gray-800">
          Bienvenue sur GridAlert
        </h1>

        <p className="text-gray-500">
          Gestion et suivi d'incidents électriques de la SBEE
        </p>

      </div>

      {/* Partie droite */}
      <div className="flex items-center gap-6">

        {/* Utilisateur */}
        <div className="flex items-center gap-3">

          <div className="w-12 h-12 rounded-full bg-red-700 text-white flex items-center justify-center font-bold">
            A
          </div>


          <div>

            <h3 className="font-semibold">
              Ariane
            </h3>

            <p className="text-sm text-gray-500">
              Client
            </p>

          </div>

        </div>

      </div>

    </header>
  );
}

export default Topbar;