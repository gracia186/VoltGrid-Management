import { useNavigate } from "react-router-dom";
import { FaLock } from "react-icons/fa";

function Forbidden() {
  const navigate = useNavigate();

  return (
    <div className="min-h-screen bg-gray-50 flex flex-col items-center justify-center text-center px-6">

      <div className="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center text-red-700 text-3xl mb-6">
        <FaLock />
      </div>

      <h1 className="text-8xl font-bold text-red-700 mb-4">403</h1>

      <h2 className="text-2xl font-bold text-gray-800 mb-3">
        Accès refusé
      </h2>

      <p className="text-gray-500 max-w-sm mb-8">
        Vous n'avez pas les droits nécessaires pour accéder à cette page.
      </p>

      <button
        onClick={() => navigate(-1)}
        className="px-6 py-3 bg-red-700 text-white rounded-xl font-semibold hover:bg-red-800 transition"
      >
        Retour
      </button>

    </div>
  );
}

export default Forbidden;