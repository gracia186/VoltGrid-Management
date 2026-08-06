import { Link } from "react-router-dom";

function Navbar() {
  return (
    <nav className="bg-white shadow-sm border-b">

      <div className="max-w-7xl mx-auto px-8">

        <div className="flex items-center justify-between h-16">

          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-full bg-red-600 flex items-center justify-center text-white font-bold">
              ⚡
            </div>
            <h1 className="text-xl font-bold text-gray-800">GridAlert</h1>
          </div>

          <div className="flex items-center gap-4">

            <Link
              to="/connexion"
              className="font-medium text-red-600 hover:text-red-800"
            >
              Connexion
            </Link>

            <Link
              to="/inscription"
              className="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700 transition"
            >
              Inscription
            </Link>

          </div>

        </div>

      </div>

    </nav>
  );
}

export default Navbar;