<?php

namespace MrJohnMain\Nina\Tests\Unit\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use ReflectionClass;

class TraitContractTest extends TestCase
{
    /** @return array<string, array{class-string, list<string>}> */
    public static function traitContracts(): array
    {
        $root = 'MrJohnMain\\Nina\\Traits\\';

        return [
            'Active' => [$root.'Active', ['scopeActive', 'scopeInactive']],
            'Categorisable' => [$root.'Categorisable', ['displayCategories', 'hasCategory', 'isRegisteredOnly']],
            'Collatoral' => [$root.'Collatoral', ['scopeVisible', 'scopeRegistered', 'scopeUnregistered', 'scopeLive', 'scopeNotLive']],
            'Contentable' => [$root.'Contentable', ['getContentParsedAttribute', 'getAbstractParsedAttribute']],
            'Editable' => [$root.'Editable', ['isAuthorised', 'getCanEditAttribute', 'getCanDeleteAttribute']],
            'Featurable' => [$root.'Featurable', ['scopeFeatured', 'scopeUnfeatured']],
            'Feedable' => [$root.'Feedable', ['getUrlAttribute', 'toFeedItem']],
            'File' => [$root.'File', ['saveFile', 'hasFile', 'getCleanFilenameAttribute']],
            'Fileable' => [$root.'Fileable', ['files', 'saveFiles']],
            'Highlightable' => [$root.'Highlightable', ['scopeHighlighted', 'scopeUnhighlighted']],
            'Identifiable' => [$root.'Identifiable', ['getIdentifierAttribute', 'findByIdentifier']],
            'Image' => [$root.'Image', ['setNewFilename', 'hasNewFile', 'thumbnail', 'preview', 'large', 'full']],
            'Imageable' => [$root.'Imageable', ['images', 'mediaImages', 'saveImages']],
            'Mediable' => [$root.'Mediable', ['media', 'featuredMedia', 'featuredOrFirstMedia', 'hasMedia']],
            'Orderable' => [$root.'Orderable', ['scopeOrdered']],
            'Ownable' => [$root.'Ownable', ['user', 'isMine', 'isAuthorised']],
            'Paginatable' => [$root.'Paginatable', ['randomise', 'paginate', 'paginateCollection']],
            'Parameterable' => [$root.'Parameterable', ['parameters', 'getParameter', 'getParameterValue', 'setParameter']],
            'Permissionable' => [$root.'Permissionable', ['scopePermitted']],
            'Purchasable' => [$root.'Purchasable', ['purchaseUrls', 'activePurchaseUrls']],
            'Referenceable' => [$root.'Referenceable', ['findByReference']],
            'Sequenced' => [$root.'Sequenced', ['scopeSequenced']],
            'Super' => [$root.'Super', ['isAuthorised', 'getCanEditAttribute', 'getCanDeleteAttribute']],
            'Viewable' => [$root.'Viewable', ['logs', 'flagViewed']],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('traitContracts')]
    public function test_trait_exposes_its_documented_public_api(string $trait, array $methods): void
    {
        $reflection = new ReflectionClass($trait);

        $this->assertTrue($reflection->isTrait(), $trait.' must remain a PHP trait.');

        foreach ($methods as $method) {
            $this->assertTrue($reflection->hasMethod($method), $trait.' is missing '.$method.'.');
        }
    }
}
