class Config(object):
    DEBUG = False
    TESTING = False

    # Trust in Lacuna Test PKI (for development purposes only!)
    TRUST_LACUNA_TEST_ROOT = False

    # --------------------------------------------------------------------------
    # REST PKI
    # --------------------------------------------------------------------------

    # ========================================================
    #    >>>> PASTE YOUR REST PKI ACCESS TOKEN BELOW <<<<
    # ========================================================
    REST_PKI_ACCESS_TOKEN='LHDjOTrN6FgbpExfHRhPNLby4sig447tZ0Mo8DYITIla_ZkTRNYA5bhnfeT6U54gFTaeCyIqigsZtvB6PwjWZTmHmYPD81lbEbde78EkGIx_229mVl_JbNPrr3_Oz1eVEYgocLiciebIxDomEzTFfyL-JKUD3Qsxg4aVE8JHONI9H_D3ytrGF-9-I35xttbLlAOsBy7JCJz8fRowHu0AB9Hl9b9EfcbRNN6132yQpUkN79ryjBxasSXZOlm_xJiDVUgub3N_0z9VDgc2qOckTUgCSKyiN7ExjCY6pYI6dI_Dnt4kgMXCoSV23NBNlxHGxZ9heKHYOuluL4X9KOJjsITQDj48-z3PIYpOcX7IOdNSQdXfoSE94qY2clSPOKonEwRzcgSlLD3v2o_GKdnNQZ8C8zZVQMsQfXSTQod0Xg_ZisU0RVSSeHQHXvLfMO6JNBed-7Xe3wh7uBR34x-P1LImgBvrj1mOLJ6NBboB4dut8XREwqw9FAjlbyqx-5L1jUyzzg'
    # This is a TRIAL token. It will be expired at 31/01/2027.
    # If the REST PKI sample doesn't work, please contact our support by email:
    # suporte@lacunasoftware.com

    # In order to use this sample on an "on premises" installation of REST PKI,
    # fill the field below with the URL address of your REST PKI installation
    # (with the trailing '/' character).
    REST_PKI_ENDPOINT = 'https://pki.rest/'

    # --------------------------------------------------------------------------
    # REST PKI Core
    # --------------------------------------------------------------------------

    # ========================================================
    #    >>>> PASTE YOUR REST PKI CORE API KEY BELOW <<<<
    # ========================================================
    REST_PKI_CORE_API_KEY = 'pkisuitesamples02|dcc470696a1c6548af3265f4a6d73efa2066d67a907f87a8d3f2a8239f0ab5d3'

    # In order to use this sample on an "on premises" installation of REST PKI
    # Core, fill the field below with the URL address of your REST PKI Core
    # installation (with the trailing '/' character).
    REST_PKI_CORE_ENDPOINT = 'https://core.pki.rest/'

    # --------------------------------------------------------------------------
    # Amplia
    # --------------------------------------------------------------------------

    # The CA's id that will be used to issue a certificate using Amplia. We
    # have configured to the sample CA from sample subscription for these
    # samples.
    AMPLIA_CA_ID = 'eaffa754-1fb5-474a-b9ef-efe43101e89f'

    # ========================================================
    #     >>>> PASTE YOUR AMPLIA API KEY BELOW <<<<
    # ========================================================
    AMPLIA_API_KEY = 'pkisuitesamples02|f1638d354035dc4e834edeba78f9d95bc442e09b967d06730805cf3b255fab03'
    # This is a TRIAL API key to use Amplia. It will expire at 31/01/2027.
    # If the Amplia's samples do not work please contact our support by email:
    # suporte@lacunasoftware.com

    # In order to use this sample on an "on premises" installation of
    # Amplia, fill the field below with the URL address of your Amplia
    # installation (with the trailing '/' character).
    AMPLIA_ENDPOINT = 'https://amplia.lacunasoftware.com/'

    # --------------------------------------------------------------------------
    # CloudHub
    # --------------------------------------------------------------------------

    # ========================================================
    #     >>>> PASTE YOUR CLOUDHUB API KEY BELOW <<<<
    # ========================================================
    CLOUDHUB_API_KEY = 'mR1j0v7L12lBHnxpgxVkIdikCN9Gm89rn8I9qet3UHo='
    # If the CloudHub samples do not work, please contact our support by email:
    # suporte@lacunasoftware.com

    # In order to use this sample on a "on premises" installation of CloudHub,
    # fill the field below with the URL address of your CloudHub installation
    # (with the trailing '/' character).
    CLOUDHUB_ENDPOINT = 'https://cloudhub.lacunasoftware.com/'

    # --------------------------------------------------------------------------
    # PKI Express
    # --------------------------------------------------------------------------

    # List of custom trusted roots. In this sample, we will get the certificate
    # files on static/ folder.
    PKI_EXPRESS_TRUSTED_ROOTS = []

    # Offline mode. Set this, if you want PKI Express to run on offline mode.
    # This mode is useful when there is no network available.
    PKI_EXPRESS_OFFLINE = False

    # --------------------------------------------------------------------------
    # Web PKI
    # --------------------------------------------------------------------------
    WEB_PKI_LICENSE = None


class ProductionConfig(Config):
    pass


class DevelopmentConfig(Config):
    DEBUG = True

    # THIS SHOULD NEVER BE USED ON A PRODUCTION ENVIRONMENT!
    TRUST_LACUNA_TEST_ROOT = True


class TestingConfig(Config):
    TESTING = True
