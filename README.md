# APINest

This module reroutes search queries submitted to Omeka S' built-in search engine to an instance of the [Loupe search engine](https://loupe-php.github.io/loupe), an "*SQLite-based, PHP-only full-text search engine built for applications that need better than LIKE %...% without the operational weight of running a separate search service*".

Current version: v0.1.2

This module is still under active development. It is recommended to wait for the v1.0 release before using it on a production environment.

## Installation

See general end user documentation for [Installing a module](http://omeka.org/s/docs/user-manual/modules/#installing-modules)

## Module settings

Once installed and activated, click the **Configure** button to set the following settings:
- **Allowed APIs**: only requests sent through these APIs will be processed. Leave unchecked to disable the processing.
  - **REST API**: the module will process the requests sent to the `/api/items/` endpoint.
  - **PHP API**: the module will process the queries submitted with the default search form

*(more implementations to come…)*.

## Usage

Each time an search is performed through an allowed API, the module reroutes the search query to the Loupe search engine and injects the results back into Omeka S' normal workflow.

*(more to come…)*

## Resources

See the [Loupe search engine](https://loupe-php.github.io/loupe) documentation.

## Copyright

Copyright 2026 Christian Morel

Licensed under the Apache License, Version 2.0 (the "License");
you may not use this file except in compliance with the License.
You may obtain a copy of the License at

http://www.apache.org/licenses/LICENSE-2.0

Unless required by applicable law or agreed to in writing, software
distributed under the License is distributed on an "AS IS" BASIS,
WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
See the License for the specific language governing permissions and
limitations under the License.
