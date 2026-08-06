import { FaBolt, FaGoogle } from "react-icons/fa";
import Button from "../../components/ui/Button";

function Register() {
  return (
    <div className="min-h-screen bg-gray-100 flex items-center justify-center px-6">

      <div className="bg-white rounded-3xl shadow-xl w-full max-w-lg p-10">

        {/* Logo */}
        <div className="flex flex-col items-center">

          <div className="w-16 h-16 rounded-full bg-red-700 flex items-center justify-center text-white text-3xl">
            <FaBolt />
          </div>

          <h1 className="mt-4 text-3xl font-bold text-gray-900">
            Créer un compte
          </h1>

          <p className="mt-2 text-gray-500">
            Rejoignez GridAlert
          </p>

        </div>

        <form className="mt-8 space-y-5">

          <input
            type="text"
            placeholder="Nom complet"
            className="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-700"
          />

          <input
            type="email"
            placeholder="Adresse e-mail"
            className="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-700"
          />

          <input
            type="tel"
            placeholder="Numéro de téléphone"
            className="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-700"
          />

          <input
            type="password"
            placeholder="Mot de passe"
            className="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-700"
          />

          <input
            type="password"
            placeholder="Confirmer le mot de passe"
            className="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-700"
          />

          <Button>
            Créer un compte
          </Button>

        </form>

        <div className="flex items-center my-6">
          <div className="flex-1 h-px bg-gray-300"></div>
          <span className="mx-4 text-gray-500 text-sm">OU</span>
          <div className="flex-1 h-px bg-gray-300"></div>
        </div>

        <button className="w-full border border-gray-300 rounded-xl py-3 flex items-center justify-center gap-3 hover:bg-gray-100 transition">
          <FaGoogle className="text-red-600" />
          Continuer avec Google
        </button>

        <p className="mt-8 text-center text-gray-600">
          Vous avez déjà un compte ?
          <span className="text-red-700 font-semibold cursor-pointer">
            {" "}Se connecter
          </span>
        </p>

      </div>

    </div>
  );
}

export default Register;