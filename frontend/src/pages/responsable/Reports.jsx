import { useState } from "react";
import { FaSearch, FaFilePdf, FaEye } from "react-icons/fa";

const fichesData = [
  {
    id: "FICHE-2026-001",
    incident: "INC-001",
    quartier: "Akpakpa",
    client: "Ariane Zossoungbo",
    numero_abonne: "SBEE-2024-001",
    responsable: "Kofi Mensah",
    techniciens: ["Brice Amoussou", "Gilles Houénou"],
    type: "Panne",
    description: "Coupure totale due à un transformateur défaillant. Remplacement effectué.",
    duree: "3h15",
    date_intervention: "25/07/2026",
    date_generation: "25/07/2026",
    statut: "Clôturé",
  },
  {
    id: "FICHE-2026-002",
    incident: "INC-003",
    quartier: "Fidjrossè",
    client: "Mariette Hounsou",
    numero_abonne: "SBEE-2024-003",
    responsable: "Kofi Mensah",
    techniciens: ["Serge Kpodékon"],
    type: "Anomalie",
    description: "Poteau incliné sécurisé. Câbles retendus et isolants remplacés.",
    duree: "2h00",
    date_intervention: "23/07/2026",
    date_generation: "23/07/2026",
    statut: "Clôturé",
  },
  {
    id: "FICHE-2026-003",
    incident: "INC-006",
    quartier: "Gbégamey",
    client: "Roméo Tchéou",
    numero_abonne: "SBEE-2024-006",
    responsable: "Kofi Mensah",
    techniciens: ["Aurèle Dansou", "Serge Kpodékon"],
    type: "Anomalie",
    description: "Poteau incliné redressé et sécurisé. Aucune coupure constatée après intervention.",
    duree: "2h35",
    date_intervention: "20/07/2026",
    date_generation: "20/07/2026",
    statut: "Clôturé",
  },
];


function Modal({ fiche, onClose }) {
  return (
    <div className="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
      <div className="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-8 relative">

        <button
          onClick={onClose}
          className="absolute top-4 right-4 text-gray-400 hover:text-red-700 text-xl font-bold"
        >
          ✕
        </button>

        <div className="flex items-center justify-between mb-6">
          <div>
            <h3 className="text-2xl font-bold text-gray-800">{fiche.id}</h3>
            <p className="text-gray-400 text-sm mt-1">Générée le {fiche.date_generation}</p>
          </div>
          <span className="bg-green-100 text-green-600 text-sm font-semibold px-4 py-1 rounded-full">
            {fiche.statut}
          </span>
        </div>

        <div className="grid grid-cols-2 gap-4 mb-6">

          <div className="bg-gray-50 rounded-xl p-4">
            <p className="text-xs text-gray-400 mb-1">Client</p>
            <p className="font-semibold text-gray-700">{fiche.client}</p>
          </div>

          <div className="bg-gray-50 rounded-xl p-4">
            <p className="text-xs text-gray-400 mb-1">N° abonné SBEE</p>
            <p className="font-semibold text-gray-700">{fiche.numero_abonne}</p>
          </div>

          <div className="bg-gray-50 rounded-xl p-4">
            <p className="text-xs text-gray-400 mb-1">Quartier</p>
            <p className="font-semibold text-gray-700">{fiche.quartier}</p>
          </div>

          <div className="bg-gray-50 rounded-xl p-4">
            <p className="text-xs text-gray-400 mb-1">Type d'incident</p>
            <p className="font-semibold text-gray-700">{fiche.type}</p>
          </div>

          <div className="bg-gray-50 rounded-xl p-4">
            <p className="text-xs text-gray-400 mb-1">Responsable</p>
            <p className="font-semibold text-gray-700">{fiche.responsable}</p>
          </div>

          <div className="bg-gray-50 rounded-xl p-4">
            <p className="text-xs text-gray-400 mb-1">Durée d'intervention</p>
            <p className="font-semibold text-gray-700">{fiche.duree}</p>
          </div>

        </div>

        <div className="bg-gray-50 rounded-xl p-4 mb-6">
          <p className="text-xs text-gray-400 mb-1">Techniciens mobilisés</p>
          <p className="font-semibold text-gray-700">
            {fiche.techniciens.join(", ")}
          </p>
        </div>

        <div className="bg-gray-50 rounded-xl p-4 mb-6">
          <p className="text-xs text-gray-400 mb-2">Compte-rendu</p>
          <p className="text-gray-600 leading-relaxed">{fiche.description}</p>
        </div>

        <button className="w-full flex items-center justify-center gap-3 py-3 rounded-xl bg-red-700 text-white font-semibold hover:bg-red-800 transition">
          <FaFilePdf />
          Exporter en PDF
        </button>

      </div>
    </div>
  );
}

function Reports() {
  const [search, setSearch] = useState("");
  const [ficheOuverte, setFicheOuverte] = useState(null);

  const fichesFiltrees = fichesData.filter((f) =>
    f.id.toLowerCase().includes(search.toLowerCase()) ||
    f.quartier.toLowerCase().includes(search.toLowerCase()) ||
    f.client.toLowerCase().includes(search.toLowerCase())
  );

  return (
    <div>

      <h2 className="text-3xl font-bold text-gray-800">
        Fiches d'intervention
      </h2>

      <p className="text-gray-500 mt-2">
        Consultez et exportez les fiches générées après chaque intervention.
      </p>

      <div className="flex items-center gap-2 bg-white rounded-xl shadow-sm px-4 py-3 mt-8 max-w-lg">
        <FaSearch className="text-gray-400" />
        <input
          type="text"
          placeholder="Rechercher une fiche..."
          className="outline-none w-full text-gray-700"
          value={search}
          onChange={(e) => setSearch(e.target.value)}
        />
      </div>

      <div className="bg-white rounded-2xl shadow-sm mt-6 p-6">

        <table className="w-full">

          <thead>
            <tr className="border-b">
              <th className="text-left py-3 text-gray-500 font-medium">N° Fiche</th>
              <th className="text-left py-3 text-gray-500 font-medium">Incident</th>
              <th className="text-left py-3 text-gray-500 font-medium">Client</th>
              <th className="text-left py-3 text-gray-500 font-medium">Quartier</th>
              <th className="text-left py-3 text-gray-500 font-medium">Date</th>
              <th className="text-left py-3 text-gray-500 font-medium">Durée</th>
              <th className="text-left py-3 text-gray-500 font-medium">Actions</th>
            </tr>
          </thead>

          <tbody>
            {fichesFiltrees.length === 0 ? (
              <tr>
                <td colSpan="7" className="text-center py-10 text-gray-400">
                  Aucune fiche trouvée.
                </td>
              </tr>
            ) : (
              fichesFiltrees.map((fiche) => (
                <tr
                  key={fiche.id}
                  className="border-b last:border-0 hover:bg-gray-50 transition"
                >

                  <td className="py-4 font-semibold text-gray-700">
                    {fiche.id}
                  </td>

                  <td className="text-gray-600">{fiche.incident}</td>

                  <td className="text-gray-600">{fiche.client}</td>

                  <td className="text-gray-600">{fiche.quartier}</td>

                  <td className="text-gray-500">{fiche.date_intervention}</td>

                  <td className="text-gray-500">{fiche.duree}</td>

                  <td>
                    <div className="flex items-center gap-3">
                      <button
                        onClick={() => setFicheOuverte(fiche)}
                        className="flex items-center gap-1 text-red-700 hover:text-red-900 font-medium transition"
                      >
                        <FaEye />
                        Voir
                      </button>
                      <button className="flex items-center gap-1 text-gray-500 hover:text-gray-700 font-medium transition">
                        <FaFilePdf />
                        PDF
                      </button>
                    </div>
                  </td>

                </tr>
              ))
            )}
          </tbody>

        </table>

      </div>

      {ficheOuverte && (
        <Modal fiche={ficheOuverte} onClose={() => setFicheOuverte(null)} />
      )}

    </div>
  );
}

export default Reports;