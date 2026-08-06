import { useState } from "react";
import { FaBolt, FaEye, FaEyeSlash } from "react-icons/fa";
import Button from "../../components/ui/Button";

function ResetPassword() {

  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

  return (
    <div className="min-h-screen bg-gray-100 flex items-center justify-center px-6">

      <div className="bg-white rounded-3xl shadow-xl w-full max-w-md p-10">

        {/* Logo */}
        <div className="flex flex-col items-center">

          <div className="w-16 h-16 rounded-full bg-red-700 flex items-center justify-center text-white text-3xl">
            <FaBolt />
          </div>

          <h1 className="mt-4 text-3xl font-bold text-gray-900">
            Nouveau mot de passe
          </h1>

          <p className="mt-2 text-center text-gray-500">
            Choisissez un nouveau mot de passe sécurisé.
          </p>

        </div>

        <form className="mt-8 space-y-5">

          {/* Nouveau mot de passe */}
          <div className="relative">

            <input
              type={showPassword ? "text" : "password"}
              placeholder="Nouveau mot de passe"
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

          {/* Confirmation */}
          <div className="relative">

            <input
              type={showConfirmPassword ? "text" : "password"}
              placeholder="Confirmer le mot de passe"
              className="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-red-700"
            />

            <button
              type="button"
              onClick={() => setShowConfirmPassword(!showConfirmPassword)}
              className="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500"
            >
              {showConfirmPassword ? <FaEyeSlash /> : <FaEye />}
            </button>

          </div>

          <Button>
            Réinitialiser le mot de passe
          </Button>

        </form>

      </div>

    </div>
  );
}

export default ResetPassword;