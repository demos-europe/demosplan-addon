# Changelog

## UNRELEASED

## v0.91 (2026-12-22)
- add `GetTopicalTagRelationsEventInterface`: batch variant of `GetTopicalTagRelationEventInterface` that asks for the topical state of many tags at once (tag id => is topical), so the answering addon needs one query instead of one per tag
- add `release.sh`: sets the version in `CHANGELOG.md` and `composer.json`, commits, tags and pushes a release
- add `TagImportHeaderValidator::TITLE_DESCRIPTION` (`Beschreibung`) and include it in `getCoreTitles()`: the optional description column of the tag import is accepted by core and addons

## v0.90 (2026-12-17)
- add `TagImportHeaderValidator` and `TagImportHeaderException` (implementing the new `TagImportHeaderExceptionInterface`): validate the header row of an imported tag file, shared by core and addons so both report the same unknown column titles

## v0.89 (2026-12-15)
- add role `RoleInterface::PLANNING_AGENCY_INTAKE` (`RMOPEB`, Fachplanung-Eingangsbearbeitung) for importing and splitting statements; allowed for `OrgaTypeInterface::MUNICIPALITY`
- `PermissionConditionBuilder::enableIfProcedureOwnedViaOrganisation()` counts `PLANNING_AGENCY_INTAKE` as a procedure-owning role; without it neither intake-only users nor users holding worker and intake together got addon permissions granted to the intake role
- fix `APIController::handleApiError()` answering access denied and lost sessions with 400 instead of 401: it checked the Finder `AccessDeniedException` instead of the Security one
- fix `APIController::handleApiError()` answering missing resources with 400 instead of 404: it checked the JsonSchema `ResourceNotFoundException` instead of `AddonResourceNotFoundException`

## v0.88 (2026-12-04)
### BREAKING CHANGES
Removed the contract surface of features being retired from core. Consumers bumping to this version
must drop references to the removed symbols (implements clauses, type hints, base classes, factory
calls); concrete methods on implementing classes may remain, as PHP allows extra methods beyond
the interface.
- removed `MasterToebInterface`, `MasterToebVersionInterface`, `MasterToebPath`, `MasterToebVersionPath`, `Paths::masterToeb()` / `masterToebVersion()`, `BaseMasterToebResourceConfigBuilder`, `BaseMasterToebVersionResourceConfigBuilder`, and `OrgaInterface::getMasterToeb()` / `setMasterToeb()`
- removed `UserInterface::getTwinUser()` / `hasTwinUser()` / `setTwinUser()`, the `twinUser` entry in `UserPath` and `BaseUserResourceConfigBuilder`
- removed `ProcedureInterface::getPlisId()` / `setPlisId()` and the `plisId` entries in `ProcedurePath` and `BaseProcedureResourceConfigBuilder`
- removed `StatementInterface::getPrioritySort()`
- removed `GlobalConfigInterface::getGatewayURLintern()` and `getXPlanLayerBaseUrl()`

## v0.87 (2026-11-26)
- add `getDescription()`/`setDescription()` to `TagInterface`: the optional plaintext description of a tag

## v0.86 (2026-11-16)
### Added
- `Contracts\Services\CustomerUrlGeneratorInterface` generates absolute urls for the host of a given customer outside of a request

## v0.85 (2026-10-30)
- require PHP `^8.2.35 || ^8.3.36 || ^8.4.27` (PHP2Shell fixes, CVE-2026-109618/109619)
- add `Contracts/Ai`: `AiModes::NONE`, `AiModeProviderInterface` (addons declare further modes and a default) and `AiModeResolverInterface` for the per-orga AI mode
- add `getAiMode()`/`setAiMode()` to `OrgaInterface`

## v0.84 (2026-10-19)
- add `MailServiceInterface` so addons can queue mails via the core mail service

## v0.83 (2026-09-23)
### Changed
- add new SegmentTagsChangedEventInterface
- Core versions > v4.44.0 will depend on min this version
- add pictogram copyright and alt text getters to ProcedureInterface
- drop the `@deprecated` tag from `PermissionIdentifier`: it pointed at enums implementing
  `PermissionIdentifierInterface`, which cannot express permission names that are first known at
  runtime, e.g. read from an addon manifest. The class stays the right choice for those.
- remove `CoreServiceInterface` from `SegmentServiceInterface`: addons no longer get the core service
  through the segment service.

## v0.82 (2026-09-04)
- Add `TagListCsvExportEventInterface`

## v0.81 (2026-08-31)
- raise `api-platform/core` to `^4.3` and the PHP floor to `^8.2` (API Platform v4 requires `php >=8.2`).
  No source changes were needed: every `ApiPlatform\*` class the bridge imports still exists in v4.3,
  and `ProviderInterface::provide()` is unchanged. Consumers must add `"symfony/type-info": "^7.4"` to
  their root `composer.json` — API Platform >=4.1 requires that component, it has no 6.x release, and
  Symfony Flex's `PackageFilter` strips `symfony/*` packages outside a pinned `extra.symfony.require`
  unless they are required at root. No Symfony 7 upgrade is required.
- pin `symfony/serializer` to `6.*.*` explicitly. The bridge imports `Symfony\Component\Serializer\*`
  but never declared the dependency, so it resolved to 7.x here while consumers run 6.4 — static
  analysis was checking a version that is not the one being shipped against.

## v0.80 (2026-08-26)
- add `getShowlist()`/`setShowlist()` to `OrgaStatusInCustomerInterface` and the `showlist` property to `OrgaStatusInCustomerPath`: the flag deciding whether an organisation is listed in the public-agency invitation list moves from `Orga` to `OrgaStatusInCustomer`, making it a per-customer setting. `Paths::orga()->statusInCustomers->showlist` only resolves with this release.

## v0.79 (2026-08-20)

### BREAKING CHANGES
Renamed the `UserFilterSet` contract layer to `Bookmark`. The entity holds a named, per-user,
per-procedure pointer at a stored query; since DPLAN-17722 that query also carries column selection,
column order and sort, so "filter set" described less than the thing actually does.

- `Contracts\Entities\UserFilterSetInterface` → `BookmarkInterface`
- `EntityPath\UserFilterSetPath` → `BookmarkPath`
- `EntityPath\Paths::userFilterSet()` → `Paths::bookmark()`
- `ResourceConfigBuilder\BaseUserFilterSetResourceConfigBuilder` → `BaseBookmarkResourceConfigBuilder`

Migration is a no-op in practice: no addon references any of these symbols, and
`UserFilterSetInterface` was an empty marker interface implemented only by core. Core renames the
entity and the `user_filter_set` table to `bookmark` alongside this release.

The `$filterSet` relationship keeps its name for now — it maps to the `filter_set_id` column and is
part of the published JSON:API surface of the `UserFilterSet` resource type, which is unchanged.

## v0.78 (2026-08-13)
- add `setProcedurePermissions()` to `PermissionsInterface` so procedure-scoped permissions can be (re)loaded from outside a request context

## v0.77 (2026-06-30)

### Fixed
- extend `PlainIdJsonApiNormalizer` to strip IRI prefixes from relationship id fields on normalization (GET) and restore plain UUIDs to full IRIs on denormalization (POST/PATCH)

## v0.76 (2026-06-25)
- add `ProcedurePhaseDefinitionMarkedAsDeletedEventInterface` so addons can listen for soft-deletion of a `ProcedurePhaseDefinition` and clean up their own related entities

## v0.75 (2026-06-11)
- add `isLocked()` and `setLocked()` to `PlaceInterface` for the new segment lock feature (segments on workflow places with `locked=true` become read-only for users without the lock administration permission)
- add `locked` attribute to `BasePlaceResourceConfigBuilder` so it is reachable via the JSON:API `Place` resource
- core versions > v4.44.0 will depend on a version greater or equal to this.

## v0.74 (2026-06-08)
### Fixed
- Declare nullable parameters explicitly (`?Type $param = null`) across the contracts and API-request
  layer to silence the PHP 8.4 / Symfony "implicitly marking parameter as nullable" deprecations.

## v0.73 (2026-05-27)
- Adds API Platform bridge infrastructure to demosplan-addon, enabling gradual migration from EDT to API Platform.
  Originally shipped as v0.69 (2026-04-13), which was released by mistake: the bridge depends on
  EDT changes that were still blocked at the time by the Doctrine ORM v3 upgrade (DPLAN-17129). With that
  blocker resolved in EDT 0.27/0.28 (addon v0.71), this work is unblocked and re-introduced here.

## v0.72 (2026-05-26)
### BREAKING CHANGES
Phase handling on `Procedure` / `Statement` / `DraftStatement` moves from string keys + YAML config to
a `ProcedurePhaseDefinition` entity. Implementers of the affected interfaces must migrate accordingly.
- removed `setPhase()` / `getPhase()` from `StatementInterface` and `DraftStatementInterface` (use `getPhaseDefinition()` / `setPhaseDefinition()`)
- removed `closed` / `closedDate` from `ProcedureInterface` (replaced by `closingPhase` on `ProcedurePhaseDefinitionInterface`)
- removed phase key / name / step / permissionSet getters and setters from `ProcedurePhaseInterface` (now carried by the phase definition)
- removed designated phase string methods from `ProcedureSettingsInterface`
- removed YAML-backed phase methods from `GlobalConfigInterface`

### Added
- `ProcedurePhaseDefinitionInterface`; `ProcedurePhaseInterface` and `StatementInterface` extended accordingly
- `ProcedurePhaseDefinitionServiceInterface` (contracts), including `findInitialDefinition` and further phase lookup methods
- `ProcedurePhaseDefinitionResourceTypeInterface` (contracts)
- `closingPhase` on `ProcedurePhaseDefinitionInterface`
- `getPhaseDefinition` on `DraftStatementInterface`
- add new GlobalConfigInterface methods to set the parameter name of the procedureId passed/used by core_procedure_slug  
  getProjectShortUrlRedirectParam, getProjectShortUrlRedirectParamLoggedin

### Fixed
- return HTTP 500 instead of 400 for PHP `Error` throwables in `APIController::handleApiError()`

## v0.71 (2026-05-19)
- upgrade to edt 0.28 to support attributes instead of annotations

## v0.70 (2026-04-14)
- add RecommendationVersionInterface, RecommendationVersionPath, and getRecommendationVersions() to StatementInterface

## v0.69 (2026-04-13)
- Adds API Platform bridge infrastructure to demosplan-addon, enabling gradual migration from EDT to API Platform.

## v0.68 (2026-03-03)
- add SegmentXlsxExportColumnsEventInterface and SegmentXlsxExportDataEventInterface

## v0.67 (2026-02-20)
- extend `ElementsServiceInterface` with `getElementsAdminList()`, `getElementObject()` and `addElement()` methods

## v0.66 (2026-02-20)
- add `FileServiceInterface::deleteFile()` method for deleting files physically and from database

## v0.65 (2026-01-23)
- add `FileServiceInterface::saveBinaryFileContent()` method for saving binary file content directly

## v0.64 (2025-09-10)
- add StatementSegmentResourceTypeInterface to prepare ResourceType usage within addon.

## v0.63 (2025-09-08)
- Core Version v4.11.0 depend on this version or greater as it implements the TagServiceInterface.
- add TagServiceInterface to prepare service usage within addon.
- Add new method to StatementInterface::getStatementsCreatedFromOriginal -this method is new within the core.

## v0.62 (2025-09-05)
- add SegmentFactoryInterface to allow Segment create/setup via addon

## v0.61 (2025-09-04)
- move SegmentTransformerInterface from core to middle-layer for usage in addon.
- add missing method to StatementInterface for method in already in use by addons.

## v0.60 (2025-09-01)
- add updateProcedureObject to ProcedureServiceInterface

## v0.59 (2025-07-31)
- add CustomerServiceInterface

## v0.58 (2025-07-28)
- add UserAccessControlServiceInterface
- add UserAccessControlInterface
 
## v0.57 (2025-06-30)
- add UserRepositoryInterface

## v0.56 (2025-05-23)
- add new Interface RecommendationRequestEventInterface

## v0.55 (2025-05-20)
- Add new UpdateTagenEventInterface

## v0.54 (2025-05-05)
- update to symfony 6

## v0.53 (2025-04-23)
 - fix wrong return type on find a place of a procedure

## v0.52 (2025-04-16)
- update return type of getRecords in ExcelImporterHandleImportedTagsRecordsEventInterface

## v0.51 (2025-04-04)
- add OrgaServiceInterface

## v0.50 (2025-03-31)
- add ManualOriginalStatementCreatedEventInterface

## v0.49 (2025-01-22)
 - Add method detachAllTopics to ProcedureInterface
 - Add DeleteTagEventInterface
 - Add ExcelImporterHandleImportedTagsRecordsEventInterface
 - Add ExcelImporterHandleSegmentsEventInterface
 - Add ExcelImporterPrePersistTagsEventInterface
 - Add GetTopicalTagRelationEventInterface
 - Add method getUsedBluePrintId to ProcedureCreatedEventInterface
 - Add TagResourceTypeInterface

## v0.48 (2025-02-13)
- add base statement validation group name to statementInterface
- Add method getBoilerplatesOfCategory to ProcedureServiceInterface

## v0.47 (2024-12-19)
- fix error in interface

## v0.46 (2024-12-19)
- add CoordinatesViewportInterface and MapProjectionConverterInterface for map related tasks

## v0.45 (2024-12-02)
- add interface for new method needed to set accessPermissions via addon

## v0.44 (2024-11-28)
- add InstitutionTagCategoryInterface and related Path
- Adjust OrgaInterface and InstitutionTagInterface (owning orga for institution tags no longer exist)
- Add method getBoilerplatesOfCategory to ProcedureServiceInterface

## v0.43 (2024-11-04)
- add OrgaResourceTypeInterface

## v0.42 (2024-10-25)
- update ProcedureSettingsInterface to be up to date with new core implementations

## v0.41 (2024-09-27)
- upgrade EDT dependencies from 0.24.42 to 0.25
- add missing methods in DoctrineResourceType
- pass correct request to parent class retrieved via request stack

## v0.40 (2024-09-20)
- Add default Map setting values to the CustomerInterface
- Move Customer constants into the CustomerInterface

## v0.39 (2024-08-06)
- Add ParagraphHandlerInterface
- Add method administrationDocumentDeleteHandler to SingleDocumentHandlerInterface

## v0.38 (2024-07-18)
- Add getter and setter to placeinterface
- add solved as a parameter in resourcetype

## v0.37 (2024-07-02)
- Add type declaration to StatementInterface::getUserName()

## v0.36 (2024-06-12)
- update deprecated Tightenco\Collect to Illuminate\Support\Collection

## v0.35 (2024-05-21)
- add methods to SingleDocumentHandlerInterface
- add interface for new event StatementPreDeleteEventInterface

## v0.34 (2024-05-16)
- add StatementCreatedViaExcelEventInterface 

## v0.33 (2024-05-13)
- add EDT dependencies (demos-europe/edt-extra)

## v0.32 (2024-04-22)
- menu highlighting not done via permissions any more

## v0.31 (2024-04-19)
- add method to FileServiceInterface

## v0.30 (2024-04-08)
- add ProcedurePhaseRepositoryInterface

## v0.29 (2024-04-05)
- add interfaces to publish procedure phase entity
- allow iteration value on a procedure phase and statement

## v0.28 (2024-02-27)
- fix user interface again as the previous fix was incomplete

## v0.27 (2024-02-27)
- fix user interface method declaration due to changes within core

## v0.26 (2024-02-16)
- fix user interface

## v0.25 (2024-02-06)
- create UuidV4Generator so that each addon is independent from Core UuidV4Generator

## v0.24 (2024-02-02)
- technical release to heal release problem in previous version
- remove unnecessary definitions from services yaml

## v0.22 (2024-01-29)
- adjust ProcedureInterface due to method-declaration-changes.


## v0.21 (2024-01-23)
- remove deprecated sensio/framework-extra-bundle
- explicitly define required symfony packages
- downgrade bundles to symfony 5.4
- update other dependencies

## v0.20 (2024-01-23)
- technical release to heal release problem in previous version

## v0.19 (2024-01-23)
- technical release as v0.18 did not change composer.json version
- this release was accidentally released as v1.19 and was withdrawn

## v0.18 (2024-01-22)
- remove unused methods because plis database is not used anymore

## v0.17 (2024-01-11)

- improve api error logging

## v0.16 (2024-01-10)
- technical release as v0.15 failed in release process

## v0.15 (2024-01-10)
- update company name in License
- update edt to version 0.24.36

## v0.14 (2024-01-04)

- add 'GetEmailIdsEventInterface'
- adjust the method 'deleteOrphanEmailAddresses': add paramater 'emailIds'

## v0.13 (2023-12-08)

- add submitType const to StatementInterface as well as an const array containing all supported submitTypes
- needed to validate the submitType choices

## v0.12 (2023-11-27)

- rename and add constants in ElementsInterface.php(breaking change)
- replace multiple constants by constant array

## v0.11 (2023-11-06)

- add ParagraphServiceInterface

## v0.10 (2023-10-25)

- add FileInfoInterface

## v0.9 (2023-09-14)

- remove GlobalConfigInterface::subdomainsAllowed

## v0.8 (2023-08-23)

- add interface needed for SegmentOracle
- this also affects DemosPipes so it depends on this version

## v0.7 (2023-08-04)

**feat** Allow addons to utilize FluentRepository  


## v0.6 (2023-07-19)

- **feat** Adjusted the PostProcedureUpdatedEventInterface.
- PostProcedureUpdateEvent::getProcedure() was removed.
- PostProcedureUpdatedEvent::getProcedureBeforeUpdate() was added.
- PostProcedureUpdatedEvent::getProcedureAfterUpdate() was added.
- PostProcedureUpdatedEvent::getModifiedValues() was added.

## v0.5 (2023-07-13)

- add interface needed for xBeteiligungAsyncAddon

## v0.4 (2023-07-06)

- Adjust UserInterface

## v0.3 (2023-06-30)

- **feat** Adjusts interfaces needed for XBeteiligung addon.
- Adjusts Events that are needed in XBeteiligung and Maillane.
- XBeteiligung and Maillane depend on this change.

## v0.2 (2023-06-29)

- **feat** Adjusts global config interface.
- the method generateDownloadFilename was removed from the GlobalConfig (from core:main) that is why the GlobalConfigInterface had to be adjusted.
- This does not affect an addon.

## v0.1.1 (2023-06-16)

- **chore** Delete method that should not be used in Customer

## v0.1 (2023-06-16)

- **feat** Added and adjusted interfaces 
- **chore** Add missing changelog entries

## v0.0.4 (2023-06-15)

- **feat** Enforce php 8.1
- **chore** Enhance interfaces

## v0.0.3 (2023-04-09)

- **fix** Use correct namespaces
- **chore** Add dependencies to composer.json 
- **chore** Add a bunch of new interfaces

## v0.0.2 (2022-11-25)

- **fix** Add a license file instead of just stating the license in `composer.json`

## v0.0.1 (2022-11-25)

Initial release.
