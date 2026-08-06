import { FaBolt, FaEnvelope } from "react-icons/fa";
import Button from "../../components/ui/Button";

function ForgotPassword() {
  return (
    <div className="min-h-screen bg-gray-100 flex items-center justify-center px-6">

      <div className="bg-white rounded-3xl shadow-xl w-full max-w-md p-10">

        {/* Logo */}
        <div className="flex flex-col items-center">

          <div className="w-16 h-16 rounded-full bg-red-700 flex items-center justify-center text-white text-3xl">
            <FaBolt />
          </div>

          <h1 className="mt-4 text-3xl font-bold text-gray-900">
            Mot de passe oublié
          </h1>

          <p className="mt-3 text-center text-gray-500">
            Entrez votre adresse e-mail.
            Nous vous enverrons un lien pour réinitialiser votre mot de passe.
          </p>

        </div>

        <form className="mt-8 space-y-5">

          <div className="relative">

            <FaEnvelope className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" />

            <input
              type="email"
              placeholder="Adresse e-mail"
              className="w-full border border-gray-300 rounded-xl pl-12 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-700"
            />

          </div>

          <Button>
            Envoyer le lien
          </Button>

        </form>

        <p className="mt-8 text-center text-gray-600">

          Retour à

          <span className="text-red-700 font-semibold cursor-pointer">
            {" "}la connexion
          </span>

        </p>

      </div>

    </div>
  );
}

export default ForgotPassword;