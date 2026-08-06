import { useState } from "react";
import { FaSearch, FaUserSlash, FaUserCheck } from "react-icons/fa";

const utilisateursData = [
  {
    id: 1,
    nom: "Zossoungbo",
    prenom: "Ariane",
    email: "ariane.zossoungbo@gmail.com",
    telephone: "+229 67 52 93 52",
    numero_abonne: "SBEE-2024-001",
    statut: "Actif",
    date_inscription: "10/01/2026",
  },
  {
    id: 2,
    nom: "Agbodé",
    prenom: "Lionel",
    email: "lionel.agbode@gmail.com",
    telephone: "+229 96 34 12 78",
    numero_abonne: "SBEE-2024-002",
    statut: "Actif",
    date_inscription: "15/01/2026",
  },
  {
    id: 3,
    nom: "Hounsou",
    prenom: "Mariette",
    email: "mariette.hounsou@yahoo.fr",
    telephone: "+229 61 23 45 89",
    numero_abonne: "SBEE-2024-003",
    statut: "Suspendu",
    date_inscription: "20/02/2026",
  },
  {
    id: 4,
    nom: "Dossou",
    prenom: "Pascal",
    email: "pascal.dossou@gmail.com",
    telephone: "+229 97 88 23 44",
    numero_abonne: "SBEE-2024-004",
    statut: "Actif",
    date_inscription: "03/03/2026",
  },
  {
    id: 5,
    nom: "Bello",
    prenom: "Fatou",
    email: "fatou.bello@gmail.com",
    telephone: "+229 64 11 09 32",
    numero_abonne: "SBEE-2024-005",
    statut: "Actif",
    date_inscription: "18/03/2026",
  },
  {
    id: 6,
    nom: "Tchéou",
    prenom: "Roméo",
    email: "romeo.tcheou@hotmail.com",
    telephone: "+229 95 77 34 61",
    numero_abonne: "SBEE-2024-006",
    statut: "Suspendu",
    date_inscription: "02/04/2026",
  },
];

function Users() {
  const [search, setSearch] = useState("");
  const [utilisateurs, setUtilisateurs] = useState(utilisateursData);
  const [filtreStatut, setFiltreStatut] = useState("Tous");

  const filtres = ["Tous", "Actif", "Suspendu"];

  const toggleStatut = (id) => {
    setUtilisateurs((prev) =>
      prev.map((u) =>
        u.id === id
          ? { ...u, statut: u.statut === "Actif" ? "Suspendu" : "Actif" }
          : u
      )
    );
  };

  const utilisateursFiltres = utilisateurs.filter((u) => {
    const matchSearch =
      u.nom.toLowerCase().includes(search.toLowerCase()) ||
      u.prenom.toLowerCase().includes(search.toLowerCase()) ||
      u.email.toLowerCase().includes(search.toLowerCase()) ||
      u.numero_abonne.toLowerCase().includes(search.toLowerCase());
    const matchStatut =
      filtreStatut === "Tous" || u.statut === filtreStatut;
    return matchSearch && matchStatut;
  });

  return (
    <div>

      <h2 className="text-3xl font-bold text-gray-800">
        Gestion des utilisateurs
      </h2>

      <p className="text-gray-500 mt-2">
        Liste des clients inscrits sur la plateforme.
      </p>

      <div className="flex items-center gap-4 mt-8">

        <div className="flex items-center gap-2 bg-white rounded-xl shadow-sm px-4 py-3 flex-1">
          <FaSearch className="text-gray-400" />
          <input
            type="text"
            placeholder="Rechercher par nom, email ou numéro abonné..."
            className="outline-none w-full text-gray-700"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
          />
        </div>

        <div className="flex gap-2">
          {filtres.map((f) => (
            <button
              key={f}
              onClick={() => setFiltreStatut(f)}
              className={`px-4 py-2 rounded-xl text-sm font-medium transition ${
                filtreStatut === f
                  ? "bg-red-700 text-white"
                  : "bg-white text-gray-600 hover:bg-red-50"
              }`}
            >
              {f}
            </button>
          ))}
        </div>

      </div>

      <div className="bg-white rounded-2xl shadow-sm mt-6 p-6">

        <table className="w-full">

          <thead>
            <tr className="border-b">
              <th className="text-left py-3 text-gray-500 font-medium">Nom</th>
              <th className="text-left py-3 text-gray-500 font-medium">Email</th>
              <th className="text-left py-3 text-gray-500 font-medium">Téléphone</th>
              <th className="text-left py-3 text-gray-500 font-medium">N° abonné</th>
              <th className="text-left py-3 text-gray-500 font-medium">Inscription</th>
              <th className="text-left py-3 text-gray-500 font-medium">Statut</th>
              <th className="text-left py-3 text-gray-500 font-medium">Action</th>
            </tr>
          </thead>

          <tbody>
            {utilisateursFiltres.length === 0 ? (
              <tr>
                <td colSpan="7" className="text-center py-10 text-gray-400">
                  Aucun utilisateur trouvé.
                </td>
              </tr>
            ) : (
              utilisateursFiltres.map((u) => (
                <tr
                  key={u.id}
                  className="border-b last:border-0 hover:bg-gray-50 transition"
                >

                  <td className="py-4 font-semibold text-gray-700">
                    {u.prenom} {u.nom}
                  </td>

                  <td className="text-gray-600">{u.email}</td>

                  <td className="text-gray-600">{u.telephone}</td>

                  <td className="text-gray-600">{u.numero_abonne}</td>

                  <td className="text-gray-500">{u.date_inscription}</td>

                  <td>
                    <span
                      className={`text-xs font-semibold px-3 py-1 rounded-full ${
                        u.statut === "Actif"
                          ? "bg-green-100 text-green-600"
                          : "bg-red-100 text-red-600"
                      }`}
                    >
                      {u.statut}
                    </span>
                  </td>

                  <td>
                    <button
                      onClick={() => toggleStatut(u.id)}
                      className={`flex items-center gap-2 text-sm font-medium transition ${
                        u.statut === "Actif"
                          ? "text-red-600 hover:text-red-800"
                          : "text-green-600 hover:text-green-800"
                      }`}
                    >
                      {u.statut === "Actif" ? (
                        <>
                          <FaUserSlash />
                          Suspendre
                        </>
                      ) : (
                        <>
                          <FaUserCheck />
                          Réactiver
                        </>
                      )}
                    </button>
                  </td>

                </tr>
              ))
            )}
          </tbody>

        </table>

      </div>

    </div>
  );
}

export default Users;