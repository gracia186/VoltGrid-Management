import {
  FaExclamationTriangle,
  FaCheckCircle,
  FaUsers,
  FaHardHat,
} from "react-icons/fa";

import StatCard from "../../components/dashboard/StatCard";

const incidentsRecents = [
  {
    id: "INC-011",
    client: "Ariane Zossoungbo",
    quartier: "Akpakpa",
    statut: "En attente",
    date: "28/07/2026",
  },
  {
    id: "INC-010",
    client: "Pascal Dossou",
    quartier: "Godomey",
    statut: "En cours",
    date: "27/07/2026",
  },
  {
    id: "INC-009",
    client: "Fatou Bello",
    quartier: "Zogbo",
    statut: "En cours",
    date: "26/07/2026",
  },
  {
    id: "INC-008",
    client: "Roméo Tchéou",
    quartier: "Gbégamey",
    statut: "Terminé",
    date: "25/07/2026",
  },
  {
    id: "INC-007",
    client: "Mariette Hounsou",
    quartier: "Fidjrossè",
    statut: "Terminé",
    date: "24/07/2026",
  },
];

const responsablesActifs = [
  { nom: "Kofi Mensah", incidents: 4, statut: "En intervention" },
  { nom: "Didier Atindéhou", incidents: 2, statut: "Disponible" },
  { nom: "Sylvain Gbaguidi", incidents: 3, statut: "En intervention" },
];

const statutColor = {
  "En attente": "text-gray-500",
  "En cours": "text-orange-500",
  Terminé: "text-green-600",
};

function Dashboard() {
  return (
    <div>

      <h2 className="text-3xl font-bold text-gray-800">
        Tableau de bord
      </h2>

      <p className="text-gray-500 mt-2">
        Vue d'ensemble de la plateforme GridAlert.
      </p>

      <div className="grid grid-cols-4 gap-6 mt-10">

        <StatCard
          title="Incidents signalés"
          value="121"
          color="#C62828"
          icon={<FaExclamationTriangle />}
        />

        <StatCard
          title="Incidents résolus"
          value="94"
          color="#16A34A"
          icon={<FaCheckCircle />}
        />

        <StatCard
          title="Clients inscrits"
          value="58"
          color="#2563EB"
          icon={<FaUsers />}
        />

        <StatCard
          title="Techniciens actifs"
          value="12"
          color="#D97706"
          icon={<FaHardHat />}
        />

      </div>

      <div className="grid grid-cols-2 gap-6 mt-10">

        {/* Incidents récents */}
        <div className="bg-white rounded-2xl shadow-sm p-6">

          <h3 className="text-xl font-bold text-gray-800 mb-6">
            Incidents récents
          </h3>

          <table className="w-full">

            <thead>
              <tr className="border-b">
                <th className="text-left py-3 text-gray-500 font-medium">N°</th>
                <th className="text-left py-3 text-gray-500 font-medium">Client</th>
                <th className="text-left py-3 text-gray-500 font-medium">Quartier</th>
                <th className="text-left py-3 text-gray-500 font-medium">Statut</th>
                <th className="text-left py-3 text-gray-500 font-medium">Date</th>
              </tr>
            </thead>

            <tbody>
              {incidentsRecents.map((inc) => (
                <tr key={inc.id} className="border-b last:border-0 hover:bg-gray-50 transition">
                  <td className="py-4 font-semibold text-gray-700">{inc.id}</td>
                  <td className="text-gray-600">{inc.client}</td>
                  <td className="text-gray-600">{inc.quartier}</td>
                  <td className={`font-semibold ${statutColor[inc.statut]}`}>
                    {inc.statut}
                  </td>
                  <td className="text-gray-500">{inc.date}</td>
                </tr>
              ))}
            </tbody>

          </table>

        </div>

        {/* Responsables actifs */}
        <div className="bg-white rounded-2xl shadow-sm p-6">

          <h3 className="text-xl font-bold text-gray-800 mb-6">
            Responsables techniques
          </h3>

          <div className="flex flex-col gap-4">
            {responsablesActifs.map((r, i) => (
              <div
                key={i}
                className="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100"
              >
                <div>
                  <p className="font-semibold text-gray-700">{r.nom}</p>
                  <p className="text-sm text-gray-400">
                    {r.incidents} incident{r.incidents > 1 ? "s" : ""} en charge
                  </p>
                </div>

                <span
                  className={`text-xs font-semibold px-3 py-1 rounded-full ${
                    r.statut === "En intervention"
                      ? "bg-orange-100 text-orange-600"
                      : "bg-green-100 text-green-600"
                  }`}
                >
                  {r.statut}
                </span>

              </div>
            ))}
          </div>

        </div>

      </div>

    </div>
  );
}

export default Dashboard;