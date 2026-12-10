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

## Install

```bash
bin/magento module:enable Acme_PetProfile
bin/magento setup:upgrade
```
