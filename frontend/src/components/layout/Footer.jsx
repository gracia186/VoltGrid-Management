import { FaFacebook, FaLinkedin, FaGithub, FaTwitter } from "react-icons/fa";

function Footer() {
  return (
    <footer className="bg-gray-900 text-white py-12">

      <div className="max-w-7xl mx-auto px-8">

        <div className="grid grid-cols-3 gap-12">

          {/* Logo */}
          <div>
            <div className="flex items-center gap-3">

              <div className="w-10 h-10 rounded-full bg-[#C62828] flex items-center justify-center font-bold">
                ⚡
              </div>

              <h2 className="text-2xl font-bold">
                GridAlert
              </h2>

            </div>

            <p className="mt-4 text-gray-400">
              Plateforme de gestion intelligente des incidents électriques.
            </p>
          </div>

          {/* Navigation */}
          <div>

            <h3 className="font-bold mb-4">
              Navigation
            </h3>

            <ul className="space-y-2 text-gray-400">

              <li>Accueil</li>
              <li>Fonctionnalités</li>
              <li>Connexion</li>
              <li>Inscription</li>

            </ul>

          </div>

          {/* Réseaux */}
          <div>

            <h3 className="font-bold mb-4">
              Nous suivre
            </h3>

            <div className="flex gap-5 text-2xl">

              <FaFacebook />
              <FaLinkedin />
              <FaTwitter />

            </div>

          </div>

        </div>

        <hr className="my-8 border-gray-700" />

        <p className="text-center text-gray-500">
          © 2026 GridAlert - Tous droits réservés.
        </p>

      </div>

    </footer>
  );
}

export default Footer;