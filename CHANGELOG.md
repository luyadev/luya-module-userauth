# CHANGELOG

All notable changes to this project will be documented in this file. This project adheres to [Semantic Versioning](http://semver.org/).
In order to read more about upgrading and BC breaks have a look at the [UPGRADE Document](UPGRADE.md).

## 1.1.3 (29. December 2026)

+ Security fix: Protected pages are no longer rendered for guests, the request ends with the redirect to the login page. The page setting "Caching" must be switched off for protected pages.

## 1.1.2 (14. Dez 2023)

+ Updated tests and GitHub workflow Actions.

## 1.1.1 (24. June 2021)

+ Fixed issue with user login and latest Yii Framework version.

## 1.1.0 (24. November 2020)

+ [#7](https://github.com/luyadev/luya-module-userauth/pull/7) Added new page propertie in order to protect for certain users (Protection checkbox must be active to have an effect).

## 1.0.1 (3. December 2019)

+ Added cache control to controllers to ensure no data is loaded from cache.

## 1.0.0 (18. July 2018)

+ First stable release
