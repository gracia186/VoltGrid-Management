import {
  FaExclamationTriangle,
  FaHourglassHalf,
  FaCheckCircle,
  FaTools,
} from "react-icons/fa";

import StatCard from "../../components/dashboard/StatCard";

const incidentsPrioritaires = [
  { id: "INC-007", quartier: "Akpakpa", priorite: "Haute" },
  { id: "INC-009", quartier: "Fidjrossè", priorite: "Haute" },
  { id: "INC-011", quartier: "Godomey", priorite: "Moyenne" },
];

const dernieresAffectations = [
  { equipe: "Équipe Alpha", incident: "INC-007", statut: "En cours" },
  { equipe: "Équipe Bravo", incident: "INC-005", statut: "Terminé" },
  { equipe: "Équipe Delta", incident: "INC-009", statut: "En cours" },
];

function Dashboard() {
  return (
    <div>

      {/* Titre */}
      <h2 className="text-3xl font-bold text-gray-800">
        Bonjour Kofi
      </h2>

      <p className="text-gray-500 mt-2">
        Bienvenue sur votre espace Responsable technique — GridAlert.
      </p>

      {/* Cartes statistiques */}
      <div className="grid grid-cols-4 gap-6 mt-10">

        <StatCard
          title="Incidents en attente"
          value="18"
          color="#C62828"
          icon={<FaExclamationTriangle />}
        />

        <StatCard
          title="En intervention"
          value="09"
          color="#F59E0B"
          icon={<FaTools />}
        />

        <StatCard
          title="Terminés"
          value="94"
          color="#16A34A"
          icon={<FaCheckCircle />}
        />

        <StatCard
          title="En attente d'équipe"
          value="05"
          color="#6B7280"
          icon={<FaHourglassHalf />}
        />

      </div>

      {/* Contenu en deux colonnes */}
      <div className="grid grid-cols-2 gap-6 mt-10">

        {/* Incidents prioritaires */}
        <div className="bg-white rounded-2xl shadow-sm p-6">

          <h3 className="text-xl font-bold text-gray-800 mb-6">
            Incidents prioritaires
          </h3>

          <div className="flex flex-col gap-4">

            {incidentsPrioritaires.map((inc) => (
              <div
                key={inc.id}
                className="flex items-center justify-between p-4 bg-red-50 border border-red-100 rounded-xl"
              >

                <div className="flex items-center gap-3">
                  <FaExclamationTriangle className="text-red-600" />
                  <div>
                    <p className="font-semibold text-gray-800">
                      {inc.quartier}
                    </p>
                    <p className="text-sm text-gray-500">{inc.id}</p>
                  </div>
                </div>

                <span
                  className={`text-sm font-semibold px-3 py-1 rounded-full ${
                    inc.priorite === "Haute"
                      ? "bg-red-100 text-red-600"
                      : "bg-yellow-100 text-yellow-600"
                  }`}
                >
                  {inc.priorite}
                </span>

              </div>
            ))}

          </div>

        </div>

        {/* Dernières affectations */}
        <div className="bg-white rounded-2xl shadow-sm p-6">

          <h3 className="text-xl font-bold text-gray-800 mb-6">
            Dernières affectations
          </h3>

          <table className="w-full">

            <thead>
              <tr className="border-b">
                <th className="text-left py-3 text-gray-500 font-medium">
                  Équipe
                </th>
                <th className="text-left py-3 text-gray-500 font-medium">
                  Incident
                </th>
                <th className="text-left py-3 text-gray-500 font-medium">
                  Statut
                </th>
              </tr>
            </thead>

            <tbody>
              {dernieresAffectations.map((aff, index) => (
                <tr key={index} className="border-b last:border-0">

                  <td className="py-4 font-semibold text-gray-700">
                    {aff.equipe}
                  </td>

                  <td className="text-gray-500">{aff.incident}</td>

                  <td>
                    <span
                      className={`text-sm font-semibold ${
                        aff.statut === "En cours"
                          ? "text-orange-500"
                          : "text-green-600"
                      }`}
                    >
                      {aff.statut}
                    </span>
                  </td>

                </tr>
              ))}
            </tbody>

          </table>

        </div>

      </div>

    </div>
  );
}

export default Dashboard;