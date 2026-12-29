# CHANGELOG

## Unreleased

- CI runs on PHP 8.2, 8.3, 8.4, 8.5 and 8.6.
- Dev: PHPUnit 11.

## 2.5.0

### New validators

EAN-99, GIAI, GS1-128, GS1 DataMatrix, GS1 QR Code, Identcode, Leitcode, IMO number, ISAN, ISSN, PZN, UEI,
and zip codes for more countries.

### Bug fixes

- ABN starting with 0 returns `false` instead of throwing a `TypeError` (#218)
- SSN: the Woolworth (`078-05-1120`) and SSA advertisement (`219-09-9999`) numbers are rejected (#217)
- Luhn-based validators (credit card, IMEI, SIREN/SIRET, ISIN…) reject letters (#216)
- Belgian structured communication: remainder 0 needs check digits `97`, so `00` is now rejected,
  and check digits 10 to 96 are no longer rejected (#215)
- Strict comparisons in CIF, CUSIP, INSEE and VIN (NA) validators

### Deprecations

- `IP` is deprecated: use `IPv4::validate()` and `IPv6::validate()`
- `Luhn` is deprecated: use `Utils::luhnForGTIN()` and `Utils::unDecorate()`

### Internal API changes

- `Utils::luhn()` is now the standard Luhn check: its `$weight` and `$divider` parameters are gone (#195)

## 2.4.0

Made the project PHP 8 compatible.
Updated dependencies.
Updated code style.

## 2.0

### BC Breaks

#### [`SSN` validator now implement `IsoCodeInterface`](https://github.com/ronanguilloux/IsoCodes/pull/73)

To validate your SSN in `2.*`:

```php
Ssn::validate($ssn)
```

instead of deprecated `1.*`

```php
$this->ssn = new Ssn();
$this->ssn->validate($ssn)
```

