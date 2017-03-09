Axioma Admin Bundle
======================

The Bundle extends Sonata Admin Bundle and adds some new functions

Contents
-------------
* [Requirements](#requirements)
* [Features](#features)
* [Complete configuration options](#complete-configuration-options)
* [Installation](#installation)
* [Usage](#usage)
* [a2lix validation and sluggable](#a2lix-validation-and-sluggable)
* [Sortable behavior in list](#sortable-behavior-in-list)
* [Remember me](#remember-me)
* [Attach Model](#attach-model)
* [Form types](#form-types)
* [List of translatable labels for overriding](#list-of-translatable-labels-for-overriding)

Requirements
-------------

This version of Bundle works correctly on Symfony 3.1 and later and uses SonataAdminBundle 3.

Features
-------------

    - Adds Sortable behaviour in admin list
    - Adds Attach form type
    - Adds Image form type
    - Adds Video form type
    - Adds Tree (nested set) choice form type
    - Adds AttachModel for File Attaching to entity

Complete configuration options
-------------
[Click here to go the WIKI page](http://lab.axioma.lv/symfony2/adminbundle/wikis/complete-configuration-options)

Installation
-------------
1. Create new symfony project
2. Add bundles to your composer.json
3. Add Axioma repository for all our bundles
4. Install the AxiomaAdminBundle via composer
5. Enable the bundles in AppKernel.php
6. Add required configuration
7. Create User/Group entities
8. Enable the admin bundles in AppKernel.php
9. Add further required configuration
10. Add optional configuration
11. Install new assets
12. Make schema update
13. Add new administrator
14. Enjoy!

***

#### 1. Create new [symfony project](http://symfony.com/download)

You can use AXIOMA-Core project instead of starting from scratch (currently no as it still doesn't support Symfony3).
See [AXIOMA-Core project](http://lab.axioma.lv/symfony2/AXIOMA-Core).

#### 2. Add these lines to the block "require" of composer.json:

```yaml
"axioma/admin-bundle": "~3.2.0",
```

Note that new minor versions could have some changes which need to be tested on your project before upgrade.
You can still feel safe to update to a new patch version.

Choose which storage engine will you use and add specific line to composer.json:

*ORM*
```yaml
"sonata-project/doctrine-orm-admin-bundle": "~3.0"
```

*ODM* (currently not tested)
```yaml
"doctrine/mongodb-odm": "1.0.*",
"doctrine/mongodb-odm-bundle": "3.0.*",
"sonata-project/doctrine-orm-admin-bundle": "~2.3.0",
```

#### 3. Add "repositories" block if not exists or add line to existing:

```yaml
"repositories": [
    {
        "type": "composer",
        "url": "http://packages.axioma.lv"
    }
]
```

Add `"secure-http": false` option to the "config" section of composer.json.

#### 4. Run composer update

```bash
composer update axioma/admin-bundle
```

#### 5. Enable part of the bundles in AppKernel.php

AdminBundle relies on other bundles to implement some features. These bundles needed for AxiomaAdminBundle to work:
* ~~GenemuFormBundle~~
* benschumi/form-bundle is temporary used instead of GenemuFormBundle
* StfalconTinymceBundle
* StofDoctrineExtensionsBundle
* ~~FOSUserBundle~~ TODO: FOSUserBundle is still not compatible with Symfony3. See https://github.com/FriendsOfSymfony/FOSUserBundle/issues/2455
* SonataAdminbundle and prerequisites

These bundles are automatically downloaded by composer as a dependency of AxiomaAdminBundle.
However, you have to enable them in your AppKernel.php, and configure them manually. Don’t forget to enable AxiomaAdminBundle too.
If a dependency is already enabled somewhere in your AppKernel.php, you don’t need to enable it again.

```php
// Dependencies
new Stof\DoctrineExtensionsBundle\StofDoctrineExtensionsBundle(),
new Stfalcon\Bundle\TinymceBundle\StfalconTinymceBundle(),
new Genemu\Bundle\FormBundle\GenemuFormBundle(),
// Sonata bundles
new Sonata\CoreBundle\SonataCoreBundle(),
new Sonata\BlockBundle\SonataBlockBundle(),
new Knp\Bundle\MenuBundle\KnpMenuBundle(),
new Sonata\IntlBundle\SonataIntlBundle(),
// User bundle
new FOS\UserBundle\FOSUserBundle(),
new Sonata\UserBundle\SonataUserBundle('FOSUserBundle'),
```

#### 6. Add required configuration in config.yml

##### a. Add Sonata admin configuration to config.yml:

```yml
sonata_block:
    default_contexts: [cms]
    blocks:
        # Enable the SonataAdminBundle block
        sonata.admin.block.admin_list:
            contexts:   [admin]
        sonata.user.block.menu:    # used to display the menu in profile pages
            contexts:   [admin]
        sonata.user.block.account: # used to display menu option (login option)
            contexts:   [admin]
        sonata.admin.block.search_result:
            contexts: [admin]
```

It is minimal required configuration for sonata bundles.
For full configuration options see [bundle's documentation](http://sonata-project.org/bundles/admin/2-3/doc/index.html).

##### b. Add Sonata user / Fos user configuration to config.yml:

```yml
fos_user:
    db_driver: orm
    firewall_name: main
    user_class: Application\Sonata\UserBundle\Entity\User
    group:
        group_class:   Application\Sonata\UserBundle\Entity\Group
        group_manager: sonata.user.orm.group_manager
    service:
        user_manager: sonata.user.orm.user_manager

sonata_user:
    manager_type: orm
```

Add this block to existing doctrine dbal configuration:
```yml
doctrine:
    dbal:
.........
        types:
            json: Sonata\Doctrine\Types\JsonType
```

It is minimal required configuration for SonataUserBundle/FosUserBundle bundles.
For full configuration options see [SonataUserBundle's documentation](http://sonata-project.org/bundles/user/2-2/doc/reference/advanced_configuration.html)
and [FosUserBundle's documentation](https://github.com/FriendsOfSymfony/FOSUserBundle/blob/1.3.x/Resources/doc/index.md).

#### 7. Create User/Group entities
To use this admin bundle you need to create user and group entities.
Detailed information about it can be found [here](https://github.com/FriendsOfSymfony/FOSUserBundle/blob/1.3.x/Resources/doc/index.md#step-3-create-your-user-class).
The quickest way is to use SonataUserBundle. Full details can be found [here](http://sonata-project.org/bundles/user/2-2/doc/reference/installation.html#extending-the-bundle).
You need to extend the bundle using console command:

```bash
php app/console sonata:easy-extends:generate SonataUserBundle -d src
```

Then you should modify newly generated entities in src/Application/Sonata/UserBundle/Entity.
Add these annotations before class definition and ID property for User entity:
```php
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="users")
 */
class User extends BaseUser
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;
```

And for Group entity:
```php
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="users_groups")
 */
class Group extends BaseGroup
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;
```

Then you need to enable the new Application bundle in AppKernel.php

```php
new Application\Sonata\UserBundle\ApplicationSonataUserBundle(),
```

**If you create your own User/Group entities, then don't forget to update fos_user configuration:
user_class and group_class properties.**

#### 8. Enable the admin bundles in AppKernel.php
```php
new Sonata\AdminBundle\SonataAdminBundle(),
new Axioma\AdminBundle\AxiomaAdminBundle(),
```

For *ORM* version add this bundle before SonataAdminBundle:
```php
new Sonata\DoctrineORMAdminBundle\SonataDoctrineORMAdminBundle(),
```


For *ODM* version add these bundles before SonataAdminBundle:
```php
new Doctrine\Bundle\MongoDBBundle\DoctrineMongoDBBundle(),
new Sonata\DoctrineMongoDBAdminBundle\SonataDoctrineMongoDBAdminBundle(),
```

#### 9. Add further required configuration in config.yml

##### a. Bundle configuration
Enable translator to use bundles default texts.

```yml
framework:
    translator:      { fallbacks: ["%locale%"] }
```

Add new form widgets to twig section
todo: check this 
```yml
twig:
.........
    form:
        resources:
            - 'AxiomaAdminBundle::form_fields.html.twig'
```

##### b. Sonata admin configuration
Add this block to config.yml:

```yml
sonata_admin:
    templates:
        layout:     AxiomaAdminBundle::custom_layout.html.twig
```

##### c. StfalconTinymceBundle configuration
Add this block to config.yml:

```yml
stfalcon_tinymce:
   include_jquery: false
   tinymce_jquery: true
   selector: ".tinymce"
   base_url: "/" # this parameter may be included if you need to override the assets_base_urls for your template engine (to override a CDN base url)
   # Get current language from the parameters.ini
   language: %locale%
   # Custom buttons
   tinymce_buttons:
   theme:
       # Advanced theme with almost all enabled plugins
       simple:
            width: 668
            height: 330
            plugins:
                - "advlist autolink lists link image charmap print preview hr anchor pagebreak textcolor"
                - "searchreplace wordcount visualblocks visualchars code fullscreen"
                - "insertdatetime media nonbreaking save table contextmenu directionality emoticons template paste"
            toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image print preview media | forecolor backcolor | example textcolor"
            image_advtab: true
       # BBCode tag compatible theme (see http://www.bbcode.org/reference.php)
       bbcode:
            plugins: ["bbcode, code, link"]
            menubar: false
            toolbar1: "bold,italic,underline,undo,redo,link,unlink,removeformat,cleanup,code"
```

##### d. Routing configuration
Add this block to routing.yml:

```yml
admin:
    resource: '@SonataAdminBundle/Resources/config/routing/sonata_admin.xml'
    prefix: /admin

_sonata_admin:
    resource: .
    type: sonata_admin
    prefix: /admin

sonata_user:
    resource: '@SonataUserBundle/Resources/config/routing/admin_security.xml'
    prefix: /admin

fos_user_resetting:
    resource: "@FOSUserBundle/Resources/config/routing/resetting.xml"
    prefix: /resetting
```

##### e. Security configuration
Add encoder for FosUserBundle

```yml
security:
.........
    encoders:
        FOS\UserBundle\Model\UserInterface: bcrypt
```

Add ROLE_SONATA_ADMIN to the role ROLE_SUPER_ADMIN in role_hierarchy:

```yml
security:
.........
    role_hierarchy:
.........
        ROLE_SUPER_ADMIN: [ROLE_USER, ROLE_SONATA_ADMIN, ROLE_ADMIN, ROLE_ALLOWED_TO_SWITCH]
```

Add provider for FosUserBundle

```yml
security:
.........
    providers:
        fos_userbundle:
            id: fos_user.user_provider.username
```

Remove all default firewalls except "dev" and add new firewall "admin" for SonataAdminBundle

```yml
security:
.........
    firewalls:
.........
        admin:
            remember_me:
                key:      "%secret%"
                lifetime: 31536000 # 365 days in seconds
                path:     /
                domain:   ~ # Defaults to the current domain from $_SERVER
            switch_user:        true
            context:            admin
            pattern:            ^/admin(.*)
            form_login:
                provider:       fos_userbundle
                csrf_provider:  form.csrf_provider
                login_path:     /admin/login
                use_forward:    false
                check_path:     /admin/login_check
                failure_path:   null
                use_referer:    true
                always_use_default_target_path: true
                default_target_path: /admin/dashboard
            logout:
                path:           /admin/logout
                target:         /admin/login
            anonymous:    true
```

Remove all default settigns from access control block and add this

```yml
security:
.........
    access_control:
        # Admin login page needs to be access without credential
        - { path: ^/admin/login$, role: IS_AUTHENTICATED_ANONYMOUSLY }
        - { path: ^/admin/logout$, role: IS_AUTHENTICATED_ANONYMOUSLY }
        - { path: ^/admin/login_check$, role: IS_AUTHENTICATED_ANONYMOUSLY }
        # Secured part of the site
        # This config requires being logged for the whole site and having the admin role for the admin part.
        # Change these rules to adapt them to your needs
        - { path: ^/admin/, role: [ROLE_ADMIN, ROLE_SONATA_ADMIN] }
        - { path: ^/.*, role: IS_AUTHENTICATED_ANONYMOUSLY }
```

#### 10. Add optional configuration

##### a. Bundle configuration

You can make it in two ways:

###### 1. Via global parameter scope (parameters.yml):

```yml
axioma.admin.enable_slug_translations: false
```

###### 2. Via bundle configuration (config.yml). It is preferable and more cleaner way:

```yml
axioma_admin:
    enable_slug_translations: false
```

##### b. StofDoctrineExtensionsBundle configuration
If you want to use sortable behavior in lists you need to add this block to config.yml:

```yml
stof_doctrine_extensions:
    orm:
        default:
            sortable: true
```

#### 11. Install new assets

```bash
php app/console assets:install web --symlink
```

#### 12. Make schema update

```bash
php app/console doctrine:schema:update --force
```

#### 13. Add new administrator with role ROLE_SUPER_ADMIN

```bash
php app/console fos:user:create admin admin@example.com 12345 --super-admin
```

#### 14. Enjoy!
Now you can open http://YOUR_DOMAIN/admin, enter "admin" for username, "12345" for password and enjoy!

Usage
-------------

### a2lix validation and sluggable
**@TODO: check this out**

If you want to use a2lix bundle and have validation (NotBlank, UniqSlug) and sluggable function for your entity translatable fields, see below:

1. Your entity must have method getObjectVars():

    public function getObjectVars()
    {
        return get_object_vars($this);
    }

2. Use next namespaces in entity:

use Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation;
use Axioma\AdminBundle\Validator\Constraints as AxiomaAssert;

3. Add @AxiomaAssert\Translatable annotation to your entity:

```php
/**
 * @ORM\Entity()
 * @ORM\Table(name="pages")
 * @Gedmo\TranslationEntity(class="\Axioma\AdminBundle\Entity\Translations\PageTranslation")
 * @AxiomaAssert\Translatable
 */
class Page { ... }
```

4. For your entity field use next annotations:
  - @TranslatableFieldAnnotation(notNull=true) if you want to check field for emptiness (like doctrine NotBlank() validation)

```php
/**
 * @TranslatableFieldAnnotation(notNull=true)
 * @Gedmo\Translatable
 * @ORM\Column(type="text", nullable=true)
 */
protected $content;
```

  - @TranslatableFieldAnnotation(uniqSlug=true) if you want to check slug field for uniqueness

```php
/**
 * @TranslatableFieldAnnotation(uniqSlug=true)
 * @ORM\Column(type="string", length=255, nullable=true)
 * @Gedmo\Translatable
 * @Gedmo\Slug(fields={"title"})
 */
protected $slug;
```

### Sortable behavior in list

To enable sortable behaviour in list you need to complete these steps:

#### 1. Enable StofDoctrineExtensionsBundle in AppKernel.php

```php
new Stof\DoctrineExtensionsBundle\StofDoctrineExtensionsBundle(),
```

#### 2. Enable sortable behavior in config.yml

```yml
stof_doctrine_extensions:
    orm:
        default:
            sortable: true
```
#### 3. Add a position field in required entity

```php
.........
use Gedmo\Mapping\Annotation as Gedmo;
.........
/**
 * @Gedmo\SortablePosition
 * @ORM\Column(name="position", type="integer")
 */
private $position;
.........
/**
 * Set position
 *
 * @param integer $position
 *
 * @return $this
 */
public function setPosition($position)
{
    $this->position = $position;

    return $this;
}

/**
 * Get position
 *
 * @return integer
 */
public function getPosition()
{
    return $this->position;
}
```

#### 4. Make database schema update

```php
php app/console doctrine:schema:update --force
```

#### 5. In your Admin class you need to add public variable and in the configureListFields method add variable assigning and a custom action

```php
.........
public $lastPosition = 0;
.........
protected function configureListFields(ListMapper $listMapper)
{
    $admin = $this->getRoot();
    $query = $admin->getModelManager()->createQuery($admin->getClass(), 'o');
    // For ORM
    $this->lastPosition = $query->select('MAX(o.position)')->getQuery()->getSingleScalarResult();
    // For ODM
    $this->lastPosition = $query->hydrate(false)->select('position')->sort('position', 'desc')->limit(1)
                ->getQuery()->getSingleResult()['position'];
.........
    $listMapper->add(
                '_action',
                'actions',
                [
                    'actions' => [
                        'edit'   => [],
                        'delete' => [],
                        'move' => array('template' => 'AxiomaAdminBundle::sortable.html.twig'),
                    ]
                ]
            );
```

#### 6. In you Admin class you need to add new route for this action

```php
.........
use Sonata\AdminBundle\Route\RouteCollection;
.........
protected function configureRoutes(RouteCollection $collection)
{
    $collection->add('move', $this->getRouterIdParameter() . '/move/{position}');
}
```

#### 7. In your Admin class you need to define the sort by field to be position

```php
protected $datagridValues = array(
     '_page' => 1,
     '_sort_order' => 'ASC',
     '_sort_by' => 'position',
 );
```

#### 8. Set third argument in service configuration to AxiomaAdminBundle:SortableAdmin

```yml
    axioma.admin.pages:
        class: %axioma.page.class.admin%
        arguments: [ null, %axioma.page.class.entity%, AxiomaAdminBundle:SortableAdmin ]
        tags:
            - { name: sonata.admin, manager_type: orm, group: %axioma.page.admin.group%, label: %axioma.page.admin.label% }
```

And now you are done!

### Remember me

To use this feature you need to add these lines in security.yml to your admin firewall settings:

```yml
security:
.........
    firewalls:
.........
        admin:
            remember_me:
                key:      "%secret%"
                lifetime: 31536000 # 365 days in seconds
                path:     /
                domain:   ~ # Defaults to the current domain from $_SERVER
```

###  Attach Model
coming soon

### Form types
coming soon


List of translatable labels for overriding
-------------

#### Domain "messages" (messages.en.yml)
* admin.position.updated: 'Position updated'

#### Domain "validators" (validators.en.yml)
* 'Field "%transFieldName%" for "%locale%" locale should not be blank.': 'Field "%transFieldName%" for "%locale%" locale should not be blank.'
* 'Slug "%slug%" for "%locale%" locale already exists.': 'Slug "%slug%" for "%locale%" locale already exists.'