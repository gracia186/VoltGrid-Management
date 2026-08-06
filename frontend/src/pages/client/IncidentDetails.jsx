function IncidentDetails() {
  return (
    <div>

      {/* En-tête */}
      <div className="flex justify-between items-center">

        <div>

          <h2 className="text-3xl font-bold text-gray-800">
            Incident INC-0001
          </h2>

          <p className="text-gray-500 mt-2">
            Consultez les détails de votre déclaration.
          </p>

        </div>

        <span className="bg-orange-100 text-orange-700 px-4 py-2 rounded-full font-semibold">
          En cours
        </span>

      </div>

      {/* Informations */}
      <div className="grid grid-cols-2 gap-8 mt-10">

        <div className="bg-white rounded-2xl shadow-sm p-6">

          <h3 className="font-bold text-xl mb-6">
            Informations
          </h3>

          <div className="space-y-4">

            <p><strong>Numéro :</strong> INC-0001</p>

            <p><strong>Quartier :</strong> Akpakpa</p>

            <p><strong>Type :</strong> Coupure générale</p>

            <p><strong>Urgence :</strong> Élevée</p>

            <p><strong>Date :</strong> 28/07/2026</p>

          </div>

        </div>

        <div className="bg-white rounded-2xl shadow-sm p-6">

          <h3 className="font-bold text-xl mb-6">
            Description
          </h3>

          <p className="text-gray-600">
            Une coupure d'électricité affecte plusieurs habitations
            depuis ce matin.
          </p>

        </div>

      </div>

      {/* Photo */}
      <div className="bg-white rounded-2xl shadow-sm p-6 mt-8">

        <h3 className="font-bold text-xl mb-6">
          Photo
        </h3>

        <div className="h-72 rounded-xl bg-gray-100 flex items-center justify-center">

          Aucune photo disponible

        </div>

      </div>

      {/* Historique */}
      <div className="bg-white rounded-2xl shadow-sm p-6 mt-8">

        <h3 className="font-bold text-xl mb-6">
          Historique
        </h3>

        <div className="space-y-5">

          <p>✅ Incident déclaré</p>

          <p>✅ Incident validé</p>

          <p>✅ Équipe affectée</p>

          <p className="text-orange-600 font-semibold">
            🔄 Intervention en cours
          </p>

        </div>

      </div>

    </div>
  );
}

export default IncidentDetails;