# MeSomb for CodeIgniter

Intégration de l’API publique MeSomb v1.1 avec le SDK PHP officiel. Le package nécessite PHP 8.2 ou supérieur et fournit un service pour CodeIgniter 4.5 ou supérieur, ainsi qu’un adaptateur manuel pour les applications CodeIgniter 3 existantes.

## CodeIgniter 4

Installez le package avec Composer.

```bash
composer require hachther/mesomb-codeigniter
```

Ajoutez les trois identifiants de votre application dans le fichier `.env` local. Pour les essais, utilisez les identifiants Sandbox.

```dotenv
mesomb.applicationKey = "VOTRE_CLE_APPLICATION"
mesomb.accessKey = "VOTRE_CLE_ACCES"
mesomb.secretKey = "VOTRE_CLE_SECRETE"
mesomb.language = "fr"
```

Le service est découvert via Composer lorsque la découverte des services est activée. Si elle est désactivée dans votre application, appelez directement `Hachther\MeSombCodeIgniter\Config\Services::mesomb(null, false)`.

### Encaissement, retrait et suivi

Appelez ces méthodes depuis le code serveur autorisé de votre application.

```php
$mesomb = service('mesomb');

$collect = $mesomb->payments->makeCollect([
    'amount' => 1500,
    'service' => 'MTN',
    'payer' => $payerPhone,
    'country' => 'CM',
    'currency' => 'XAF',
    'idempotency_key' => $storedCollectKey,
]);

$deposit = $mesomb->payments->makeDeposit([
    'amount' => 1500,
    'service' => 'MTN',
    'receiver' => $recipientPhone,
    'country' => 'CM',
    'currency' => 'XAF',
    'mode' => 'asynchronous',
    'idempotency_key' => $storedDepositKey,
]);

$transactions = $mesomb->payments->getTransactions([$mesombTransactionId]);
```

Enregistrez vos clés d’idempotence avant le premier appel. Après un délai d’attente, réutilisez la même clé avec les mêmes paramètres. Une réponse `PENDING` indique une opération en cours. Consultez son statut avant de livrer une commande ou de confirmer un retrait. `getTransactions()` lit le statut enregistré et `checkTransactions()` peut demander une vérification auprès du fournisseur.

Le client `payments` donne également accès au statut de l’application, au remboursement et à la vérification d’un contact. Le client `checkout` expose les opérations de session Checkout fournies par le SDK. Consultez le [SDK PHP MeSomb](https://github.com/hachther/mesomb-php) pour les paramètres et les exceptions de chaque opération.

Pour gérer plusieurs comptes, construisez un `Hachther\MeSombCodeIgniter\Client` distinct avec les trois identifiants de chaque application. Le package ne modifie pas les identifiants globaux du SDK.

## Adaptateur CodeIgniter 3

Activez l’autoload Composer de votre application, puis copiez `application/config/mesomb.php` et `application/libraries/Mesomb_api.php` dans les dossiers correspondants. Configurez `MESOMB_APP_KEY`, `MESOMB_ACCESS_KEY` et `MESOMB_SECRET_KEY` dans l’environnement PHP.

```php
$this->load->library('mesomb_api');
$mesomb = $this->mesomb_api->client();
```

Les anciennes méthodes d’exemple `initiatePayment()`, `checkPaymentStatus()` et `refundPayment()` sont remplacées par `makeCollect()`, `getTransactions()` et `refundTransaction()` sur le client `payments`. L’ancienne méthode `cancelPayment()` n’a pas d’équivalent direct pour les transactions de paiement. Pour une session Checkout, utilisez `checkout->expire()` si le flux le permet.

Le package ne déclare aucune route publique ni aucun récepteur de webhook.
