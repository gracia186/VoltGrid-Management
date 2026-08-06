import { Link } from "react-router-dom";

function CTASection() {
  return (
    <section className="py-24">
      <div className="max-w-7xl mx-auto px-8">

        <div className="bg-[#C62828] rounded-3xl p-16 text-center text-white">

          <h2 className="text-4xl font-bold">
            Prêt à améliorer la gestion des incidents ?
          </h2>

          <p className="mt-6 text-lg text-red-100 max-w-2xl mx-auto">
            Rejoignez GridAlert et contribuez à une gestion plus rapide,
            plus efficace et plus transparente des incidents électriques.
          </p>

          <div className="mt-10 flex justify-center gap-6">

            <Link
              to="/inscription"
              className="bg-white text-red-700 font-semibold px-7 py-3 rounded-xl hover:bg-red-50 transition"
            >
              Commencer
            </Link>

            <Link
              to="/connexion"
              className="border border-white text-white font-semibold px-7 py-3 rounded-xl hover:bg-red-700 transition"
            >
              Connexion
            </Link>

          </div>

        </div>

      </div>
    </section>
  );
}

export default CTASection;