import { Link } from "react-router-dom";
import { FaArrowRight, FaBolt } from "react-icons/fa";

function HeroSection() {
  return (
    <section className="bg-white py-20">
      <div className="max-w-7xl mx-auto px-8">

        <div className="grid grid-cols-2 gap-16 items-center">

          <div>

            <span className="inline-flex items-center gap-2 bg-red-100 text-red-700 px-4 py-2 rounded-full font-medium">
              <FaBolt />
              Gestion intelligente des incidents
            </span>

            <h1 className="mt-8 text-6xl font-extrabold leading-tight text-gray-900">
              Une plateforme moderne pour
              <span className="text-red-700">
                {" "}gérer les incidents électriques.
              </span>
            </h1>

            <p className="mt-6 text-lg leading-8 text-gray-600">
              Signalez un incident, suivez son évolution,
              coordonnez les équipes techniques
              et générez automatiquement les fiches d'intervention.
            </p>


          </div>

          <div className="bg-red-50 rounded-3xl p-8 border border-red-100 shadow-lg">

            <div className="bg-white rounded-2xl p-6 shadow">

              <h3 className="text-xl font-bold text-gray-800">
                Tableau de bord
              </h3>

              <div className="mt-6 space-y-4">

                <div className="flex justify-between items-center bg-gray-50 p-4 rounded-xl">
                  <span>Incidents signalés</span>
                  <span className="font-bold text-red-700">128</span>
                </div>

                <div className="flex justify-between items-center bg-gray-50 p-4 rounded-xl">
                  <span>Interventions en cours</span>
                  <span className="font-bold text-orange-500">18</span>
                </div>

                <div className="flex justify-between items-center bg-gray-50 p-4 rounded-xl">
                  <span>Incidents résolus</span>
                  <span className="font-bold text-green-600">110</span>
                </div>

                <div className="bg-red-700 rounded-xl p-5 text-white">
                  <p className="text-sm">Dernière intervention</p>
                  <h4 className="text-lg font-bold mt-2">Quartier Akpakpa</h4>
                  <p className="text-red-100 mt-2">Équipe Alpha affectée</p>
                </div>

              </div>

            </div>

          </div>

        </div>

      </div>
    </section>
  );
}

export default HeroSection;