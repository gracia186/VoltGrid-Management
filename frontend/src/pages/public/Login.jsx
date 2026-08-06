import { useState } from "react";
import {
  FaBolt,
  FaGoogle,
  FaEye,
  FaEyeSlash,
} from "react-icons/fa";

import Button from "../../components/ui/Button";

function Login() {

  // Afficher ou masquer le mot de passe
  const [showPassword, setShowPassword] = useState(false);

  return (
    <div className="min-h-screen bg-gray-100 flex items-center justify-center px-6">

      <div className="bg-white rounded-3xl shadow-xl w-full max-w-md p-10">

        {/* Logo */}
        <div className="flex flex-col items-center">

          <div className="w-16 h-16 rounded-full bg-red-700 flex items-center justify-center text-white text-3xl">
            <FaBolt />
          </div>

          <h1 className="mt-4 text-3xl font-bold text-gray-900">
            GridAlert
          </h1>

          <p className="mt-2 text-gray-500">
            Connectez-vous à votre compte
          </p>

        </div>

        {/* Formulaire */}
        <form className="mt-10 space-y-5">

          {/* Email */}
          <input
            type="email"
            placeholder="Adresse e-mail"
            className="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-700"
          />

          {/* Mot de passe */}
          <div className="relative">

            <input
              type={showPassword ? "text" : "password"}
              placeholder="Mot de passe"
              className="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-red-700"
            />

            <button
              type="button"
              onClick={() => setShowPassword(!showPassword)}
              className="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500"
            >
              {showPassword ? <FaEyeSlash /> : <FaEye />}
            </button>

          </div>

          {/* Mot de passe oublié */}
          <div className="flex justify-end">
            <a
              href="/mot de passe oublie"
              className="text-sm text-red-700 hover:underline"
            >
              Mot de passe oublié ?
            </a>
          </div>

          {/* Bouton */}
          <Button>
            Se connecter
          </Button>

        </form>

        {/* Inscription */}
        <p className="mt-8 text-center text-gray-600">

          Vous n'avez pas de compte ?

          <span className="text-red-700 font-semibold cursor-pointer">
            {" "}Créer un compte
          </span>

        </p>

      </div>

    </div>
  );
}

export default Login;