import {
  FaExclamationTriangle,
  FaClock,
  FaCheckCircle,
  FaHourglassHalf,
} from "react-icons/fa";

import StatCard from "../../components/dashboard/StatCard";

function Dashboard() {
  return (
    <div>

      {/* Titre */}
      <h2 className="text-3xl font-bold text-gray-800">
        Bonjour Ariane
      </h2>

      <p className="text-gray-500 mt-2">
        Bienvenue sur votre espace GridAlert.
      </p>

      {/* Cartes statistiques */}
      <div className="grid grid-cols-4 gap-6 mt-10">

        <StatCard
          title="Incidents signalés"
          value="08"
          color="#C62828"
          icon={<FaExclamationTriangle />}
        />

        <StatCard
          title="En cours"
          value="02"
          color="#F59E0B"
          icon={<FaClock />}
        />

        <StatCard
          title="Résolus"
          value="06"
          color="#16A34A"
          icon={<FaCheckCircle />}
        />

        <StatCard
          title="En attente"
          value="00"
          color="#6B7280"
          icon={<FaHourglassHalf />}
        />

      </div>

      {/* Historique */}
      <div className="bg-white rounded-2xl shadow-sm mt-10 p-6">

        <h3 className="text-xl font-bold text-gray-800 mb-6">
          Incidents récents
        </h3>

        <table className="w-full">

          <thead>

            <tr className="border-b">

              <th className="text-left py-3">N°</th>

              <th className="text-left py-3">Quartier</th>

              <th className="text-left py-3">Statut</th>

              <th className="text-left py-3">Date</th>

            </tr>

          </thead>

          <tbody>

            <tr className="border-b">

              <td className="py-4">INC-001</td>

              <td>Akpakpa</td>

              <td className="text-orange-500 font-semibold">
                En cours
              </td>

              <td>25/07/2026</td>

            </tr>

            <tr className="border-b">

              <td className="py-4">INC-002</td>

              <td>Cadjèhoun</td>

              <td className="text-green-600 font-semibold">
                Résolu
              </td>

              <td>23/07/2026</td>

            </tr>

            <tr>

              <td className="py-4">INC-003</td>

              <td>Fidjrossè</td>

              <td className="text-gray-500 font-semibold">
                En attente
              </td>

              <td>22/07/2026</td>

            </tr>

          </tbody>

        </table>

      </div>

    </div>
  );
}

export default Dashboard;