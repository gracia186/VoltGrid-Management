import { Link } from "react-router-dom";

function MyIncidents() {
  return (
    <div>

      {/* Titre */}
      <div className="flex justify-between items-center mb-8">

        <div>

          <h2 className="text-3xl font-bold text-gray-800">
            Mes incidents
          </h2>

          <p className="text-gray-500 mt-2">
            Consultez et suivez vos déclarations.
          </p>

        </div>

      </div>

      {/* Recherche + filtre */}
      <div className="bg-white rounded-2xl shadow-sm p-6 mb-8">

        <div className="flex gap-4">

          <input
            type="text"
            placeholder="Rechercher un incident..."
            className="flex-1 border rounded-xl px-4 py-3"
          />

          <select className="border rounded-xl px-4 py-3">

            <option>Tous</option>
            <option>En attente</option>
            <option>En cours</option>
            <option>Résolu</option>

          </select>

        </div>

      </div>

      {/* Tableau */}
      <div className="bg-white rounded-2xl shadow-sm overflow-hidden">

        <table className="w-full">

          <thead className="bg-gray-100">

            <tr>

              <th className="text-left p-4">N°</th>

              <th className="text-left p-4">Quartier</th>

              <th className="text-left p-4">Type</th>

              <th className="text-left p-4">Statut</th>

              <th className="text-left p-4">Date</th>

              <th className="text-center p-4">Action</th>

            </tr>

          </thead>

          <tbody>

            <tr className="border-t">

              <td className="p-4">INC-0001</td>

              <td>Akpakpa</td>

              <td>Coupure générale</td>

              <td>
                <span className="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">
                  En cours
                </span>
              </td>

              <td>28/07/2026</td>

              <td className="text-center">
               <Link
                    to="/dashboard/incident/1"
                    className="bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-800"
                >
                    Voir
                </Link> 
              </td>

            </tr>

            <tr className="border-t">

              <td className="p-4">INC-0002</td>

              <td>Cadjèhoun</td>

              <td>Transformateur</td>

              <td>
                <span className="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                  Résolu
                </span>
              </td>

              <td>25/07/2026</td>

              <td className="text-center">
                <Link
                    to="/dashboard/incident/1"
                    className="bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-800"
                >
                    Voir
                </Link>
              </td>

            </tr>

          </tbody>

        </table>

      </div>

    </div>
  );
}

export default MyIncidents;