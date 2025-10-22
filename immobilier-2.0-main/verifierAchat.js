function verifierAchat(prix, description) {
        var budgetClient = 1700; // Budget maximal du client
        var fraisAgence = prix * 0.07; // Calcul des frais d'agence de 7%
        var totalAvecFrais = prix + fraisAgence; // Prix total avec les frais

        if (totalAvecFrais > budgetClient) {
            alert("Désolé, vous ne pouvez pas acheter le " + description + " car le prix total de " + totalAvecFrais + " euros dépasse votre budget de " + budgetClient + " euros.");
        } else {
            alert("Félicitations! Vous pouvez acheter le " + description + " pour " + totalAvecFrais + " euros, frais d'agence inclus.");
        }
    }
