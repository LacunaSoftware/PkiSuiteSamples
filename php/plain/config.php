<?php

function getConfig()
{
    return array(

        // =========================================================================================
        // Application Settings
        // =========================================================================================

        // Trust in Lacuna Test PKI (for development purposes only!)
        "trustLacunaTestRoot" => true,
        // THIS SHOULD NEVER BE USED ON A PRODUCTION ENVIRONMENT!

        // -----------------------------------------------------------------------------------------
        // REST PKI
        // -----------------------------------------------------------------------------------------
        'restPki' => [

            // ====================================================
            //     >>>> PASTE YOUR REST PKI ACCESS TOKEN BELOW <<<<
            // ====================================================
            'accessToken' => 'LHDjOTrN6FgbpExfHRhPNLby4sig447tZ0Mo8DYITIla_ZkTRNYA5bhnfeT6U54gFTaeCyIqigsZtvB6PwjWZTmHmYPD81lbEbde78EkGIx_229mVl_JbNPrr3_Oz1eVEYgocLiciebIxDomEzTFfyL-JKUD3Qsxg4aVE8JHONI9H_D3ytrGF-9-I35xttbLlAOsBy7JCJz8fRowHu0AB9Hl9b9EfcbRNN6132yQpUkN79ryjBxasSXZOlm_xJiDVUgub3N_0z9VDgc2qOckTUgCSKyiN7ExjCY6pYI6dI_Dnt4kgMXCoSV23NBNlxHGxZ9heKHYOuluL4X9KOJjsITQDj48-z3PIYpOcX7IOdNSQdXfoSE94qY2clSPOKonEwRzcgSlLD3v2o_GKdnNQZ8C8zZVQMsQfXSTQod0Xg_ZisU0RVSSeHQHXvLfMO6JNBed-7Xe3wh7uBR34x-P1LImgBvrj1mOLJ6NBboB4dut8XREwqw9FAjlbyqx-5L1jUyzzg',
            // This is a TRIAL token. It will be expired at 31/01/2027.
            // If the REST PKI sample doesn't work, please contact our support by email: suporte@lacunasoftware.com

            // Address of your Rest PKI installation (with the trailing '/' character)
            "endpoint" => 'https://pki.rest/',
        ],

        // -----------------------------------------------------------------------------------------
        // REST PKI NG
        // -----------------------------------------------------------------------------------------
        'restPkiNg' => [

            // ====================================================
            //     >>>> PASTE YOUR REST PKI API KEY BELOW <<<<
            // ====================================================
            'apiKey' => 'pkisuitesamples02|dcc470696a1c6548af3265f4a6d73efa2066d67a907f87a8d3f2a8239f0ab5d3',
            // This is a TRIAL API KEY. It will be expired at 31/01/2027.
            // If the REST PKI NG sample doesn't work, please contact our support by email: suporte@lacunasoftware.com

            // Address of your Rest PKI NG installation (with the trailing '/' character)
            "endpoint" => 'https://core.pki.rest/',
        ],

        // -----------------------------------------------------------------------------------------
        // Amplia
        // -----------------------------------------------------------------------------------------
        'amplia' => [

            // The CA's id that will be used to issue a certificate using Amplia. We have configured
            // it with the sample CA from the sample subscription for these samples.
            'caId' => 'eaffa754-1fb5-474a-b9ef-efe43101e89f',

            // The CA's id that will be used to issue an attribute certificate using Amplia. Attribute
            // certificates require a CA configured to issue this kind of certificate, which is
            // different from the CA used above for regular (public key) certificates.
            'attributeCaId' => 'c5882160-08d0-4c66-be63-019f13c60683',

            // ======================================================
            //       >>>> PASTE YOUR AMPLIA API KEY BELOW <<<<
            // ======================================================
            'apiKey' => 'pkisuitesamples02|f1638d354035dc4e834edeba78f9d95bc442e09b967d06730805cf3b255fab03',
            // This is a TRIAL API key to use Amplia. It will expire at 31/01/2027.
            // If the Amplia's samples do not work please contact our support by email:
            // suporte@lacunasoftware.com

            // In order to use this sample on an "on premises" installation of Amplia, fill the
            // field below with the URL address of your Amplia installation (with the trailing '/'
            // character).
            'endpoint' => null,
        ],

        // -----------------------------------------------------------------------------------------
        // PKI Express
        // ----------------------------------------------------------------------------------------

        "pkiExpress" => array(

            // List of custom trusted roots. In this sample, we will get the certificate files on
            // resources folder.
            "trustedRoots" => [],

            // Offline mode. Set this if you want PKI Express to run in offline mode. This mode
            // is useful when there is no network available.
            "offline" => false,

            # Default password to be used on generating a PKCS #12 file.
            "pkcs12Password" => "FZQkTVLy2MErFCu2H0e8Lq9QPW2cqEgMrp/PES9m5JZ9xej6mCheNtuK8bj/qLhMsV4PvPg2w964A8E/N2WaYA",
        ),
        // -----------------------------------------------------------------------------------------
        // Cloudhub
        // -----------------------------------------------------------------------------------------
        'cloudHub' => [
            // ====================================================
            //     >>>> PASTE YOUR CLOUDHUB API KEY BELOW <<<<
            // ====================================================
            'apiKey' => 'mR1j0v7L12lBHnxpgxVkIdikCN9Gm89rn8I9qet3UHo=',
            // If the CLOUDHUB sample doesn't work, please contact our support by email: suporte@lacunasoftware.com

            // Address of your CLOUDHUB installation (with the trailing '/' character)
            "endpoint" => 'https://cloudhub.lacunasoftware.com/',
        ],

        // -----------------------------------------------------------------------------------------
        // Web PKI
        // -----------------------------------------------------------------------------------------

        "webPki" => array(

            // Base64-encoded binary license for the Web PKI. This value is passed to Web PKI
            // component's constructor.
            "license" => null
        )

    );
}