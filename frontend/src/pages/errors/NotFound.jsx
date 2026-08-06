import { useNavigate } from "react-router-dom";
import { FaBolt } from "react-icons/fa";

function NotFound() {
  const navigate = useNavigate();

  return (
    <div className="min-h-screen bg-gray-50 flex flex-col items-center justify-center text-center px-6">

      <div className="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center text-red-700 text-3xl mb-6">
        <FaBolt />
      </div>

      <h1 className="text-8xl font-bold text-red-700 mb-4">404</h1>

      <h2 className="text-2xl font-bold text-gray-800 mb-3">
        Page introuvable
      </h2>

      <p className="text-gray-500 max-w-sm mb-8">
        La page que vous cherchez n'existe pas ou a été déplacée.
      </p>

      <button
        onClick={() => navigate("/")}
        className="px-6 py-3 bg-red-700 text-white rounded-xl font-semibold hover:bg-red-800 transition"
      >
        Retour à l'accueil
      </button>

    </div>
  );
}

export default NotFound;