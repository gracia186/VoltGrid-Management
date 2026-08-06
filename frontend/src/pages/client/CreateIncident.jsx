function CreateIncident() {
  return (
    <div className="grid grid-cols-3 gap-8">

      {/* =========================
          COLONNE GAUCHE
      ========================== */}
      <div className="relative bg-white rounded-2xl shadow-sm p-8 overflow-hidden">

        {/* Image filigrane */}
        <div
          className="absolute inset-0 bg-cover bg-center opacity-15"
          style={{
            backgroundImage: "url('/images/intervention.jpg')",
          }}
        ></div>

        <div className="relative z-10">

          <h2 className="text-2xl font-bold text-red-700">
            Déclarer un incident
          </h2>

          <p className="mt-4 text-gray-600">
            Remplissez soigneusement le formulaire.
          </p>

          {/* Assistance */}
          <div className="mt-8 bg-yellow-50 border border-yellow-300 rounded-xl p-5">

            <h3 className="font-bold text-yellow-700">
              📞 Assistance
            </h3>

            <p className="mt-2 text-gray-700">
              Pour toute information complémentaire,
              contactez le Centre d'Appel
              <strong> Call Me SBEE </strong>
              au <strong>7302</strong>.
            </p>

          </div>

          {/* Avertissement */}
          <div className="mt-6 bg-red-50 border border-red-200 rounded-xl p-5">

            <h3 className="font-bold text-red-700">
              ⚠️ Avertissement
            </h3>

            <p className="mt-2 text-gray-700 text-sm">
              Toute fausse déclaration d'incident est passible de sanctions, notamment la suspension
              de l'alimentation électrique et/ou une amende, conformément aux dispositions en vigueur.
            </p>

          </div>

        </div>

      </div>

      {/* =========================
          COLONNE DROITE
      ========================== */}
      <div className="col-span-2 bg-white rounded-2xl shadow-sm p-8">

        <h2 className="text-2xl font-bold text-gray-800">
          Formulaire de déclaration
        </h2>

        <p className="text-gray-500 mt-2">
          Les champs marqués (*) sont obligatoires.
        </p>

        <div className="bg-gray-50 border rounded-2xl p-5 mb-8">

            <h3 className="font-bold text-gray-800">
                Déclaration effectuée par
            </h3>

            <div className="mt-4 flex items-center gap-4">

                <div className="w-14 h-14 rounded-full bg-red-700 text-white flex items-center justify-center font-bold text-xl">
                    A
                </div>

                <div>

                    <p className="font-semibold">
                         Ariane
                    </p>

                    <p className="text-gray-500 text-sm">
                        ariane@email.com
                    </p>

                </div>

            </div>

        </div>

        <form className="mt-8 space-y-6">

            {/* Numéro d'abonné */}
            <div>
                <label className="block font-medium mb-2">
                    Numéro d'abonné SBEE *
                </label>

                <input
                    type="text"
                    placeholder="Ex : 10110825274F"
                    className="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-700"
                />

                <p className="text-sm text-gray-500 mt-2">
                    Format : 11 chiffres suivis d'une lettre majuscule.
                </p>
            </div>

            {/* Nom */}
            <div>
                <label className="block font-medium mb-2">
                     Nom de l'abonné
                </label>

                <input
                    type="text"
                    disabled
                    placeholder="Rempli automatiquement"
                    className="w-full bg-gray-100 border rounded-xl px-4 py-3"
                />
            </div>

            {/* Quartier */}
            <div>
                <label className="block font-medium mb-2">
                    Quartier
                </label>

                <input
                     type="text"
                    disabled
                    placeholder="Rempli automatiquement"
                    className="w-full bg-gray-100 border rounded-xl px-4 py-3"
                />
            </div>

            {/* Type */}
            <div>
                <label className="block font-medium mb-2">
                    Type d'incident *
                </label>

                <select
                    className="w-full border border-gray-300 rounded-xl px-4 py-3"
                >
                    <option>Choisir...</option>
                    <option>Panne générale</option>
                    <option>Coupure isolée</option>
                    <option>Transformateur</option>
                    <option>Câble endommagé</option>
                    <option>Poteau électrique</option>
                    <option>Autre</option>
                </select>
            </div>

            {/* Urgence */}
            <div>
                <label className="block font-medium mb-2">
                    Niveau d'urgence *
                </label>

                <select
                    className="w-full border border-gray-300 rounded-xl px-4 py-3"
                >
                    <option>Choisir...</option>
                    <option>Faible</option>
                    <option>Moyenne</option>
                    <option>Élevée</option>
                    <option>Critique</option>
                </select>
            </div>

            {/* Description */}
            <div>
                <label className="block font-medium mb-2">
                    Description *
                </label>

                <textarea
                    rows="5"
                    placeholder="Décrivez le problème rencontré..."
                    className="w-full border border-gray-300 rounded-xl px-4 py-3 resize-none">
                </textarea>
            </div>

            {/* Photo */}
            <div>
                <label className="block font-medium mb-2">
                     Ajouter une photo
                </label>

                <label className="block border-2 border-dashed border-red-300 rounded-2xl p-8 text-center cursor-pointer hover:border-red-700 hover:bg-red-50 transition">

                <div className="text-4xl">
                    📷
                </div>

                <p className="mt-3 font-semibold text-gray-700">
                    Cliquez pour ajouter une photo
                </p>

                <p className="text-sm text-gray-500 mt-2">
                    PNG • JPG • JPEG
                </p>

                <input
                    type="file"
                    className="hidden"
                />

                </label>
            </div>

            {/* Bouton */}
            <button
                className="w-full bg-red-700 hover:bg-red-800 text-white py-4 rounded-xl font-semibold transition"
            >
                Déclarer l'incident
            </button>

        </form>

        </div>

    </div>
    );
}

export default CreateIncident;