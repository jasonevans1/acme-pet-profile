# Acme_PetProfile

Pet profiles for Acme Pet Supply customers. The mobile app (iOS and Android) and the headless storefront use these through the Adobe Commerce GraphQL API.

## Platform context

| | |
|---|---|
| Adobe Commerce | 2.4.9 on Adobe Commerce Cloud |
| Customers | ~3M accounts |
| Pet profiles | ~8M rows (expected within 12 months of launch) |
| Store views | 15+ (6 countries, several languages) |
| GraphQL traffic | ~750 requests per second at peak |
| CDN | Fastly in front of all GraphQL GET requests |

## What's in the module

- `acme_pet_breed` and `acme_pet_breed_label`: breed reference data with per-store labels.
- `acme_pet_profile`: customer pet profiles, exposed to API clients by a public UID.
- GraphQL:
  - `customer { pets { ... } }`, including `breed` and `recommended_products`
  - `createPet` and `updatePet` mutations
  - `petBreeds(species)` for the app's breed picker
  - `recommended_for_my_pet` on `ProductInterface`, for product listings
- Recommendations from the Acme recommendations service. Configure under Stores > Configuration > Customers > Pet Profiles.
- Nightly cron that removes pet profiles nobody has viewed for 24 months (data retention policy).

## Tests

```bash
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist app/code/Acme/PetProfile/Test/Unit
```

The Postman collection in `postman/` covers the mobile app flows: token, breeds, create, list and update.

## Install

```bash
bin/magento module:enable Acme_PetProfile
bin/magento setup:upgrade
```
