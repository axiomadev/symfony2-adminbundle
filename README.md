Axioma Admin Bundle
======================

The Bundle extends Sonata Admin Bundle and adds some new functions

Features
-------------

    - Adds Attach form type
    - Adds Image form type
    - Adds Video form type
    - Adds Tree (nested set) choice form type
    - Adds AttachModel for File Attaching to entity
    - Adds Sortable behaviour in admin list

### old
    - Adds Admin Dashboard with icons
    - Adds Custom tabs behaviour in edit/create mode (WIP)

Installation
-------------
    1. Download AxiomaAdminBundle using composer
    2. Enable the Bundle
    3. Install assets

    - Add line to the block "require":
        "axioma/admin-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/admin-bundle":{ "type":"git", "url":"git@lab.axioma.lv:symfony2/adminbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\AdminBundle\AxiomaAdminBundle(),"

    - Install new assets:
        php app/console assets:publish web --symlink


Configuration
-------------
    1. Import form resources from
    2. Add admin bundle into assetic
    3. Configure sonata admin bundle to use new dashboard
    4. Enable new feautures

    # Add to parameters.yml:
    Add axioma.admin.enable_slug_translations: 1 to parameters.yml to enable i18n slug listener
    # or add this in config.yml
```yml
    axioma_admin:
        enable_slug_translations: true
```

    # Add to config.yml
    twig:
        debug:            "%kernel.debug%"
        strict_variables: "%kernel.debug%"
        form:
            resources:
                - 'AxiomaAdminBundle::form_fields.html.twig'

    assetic:
        debug:          %kernel.debug%
        use_controller: false
        bundles:        [AxiomaAdminBundle]

    sonata_admin:
        templates:
            layout:     SonataAdminBundle::custom_layout.html.twig

    stfalcon_tinymce:
       include_jquery: false
       tinymce_jquery: true
       selector: ".tinymce"
       base_url: "/" # this parameter may be included if you need to override the assets_base_urls for your template engine (to override a CDN base url)
       # Get current language from the parameters.ini
       language: %locale%
       # Custom buttons
       tinymce_buttons:
       theme: advanced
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

    # Add to your routing.yml:
        axioma_admin_bundle:
            resource: "@AxiomaAdminBundle/Resources/config/routing.yml"
            prefix:   /

    # Include bundles in AppKernel.php:
        new Stof\DoctrineExtensionsBundle\StofDoctrineExtensionsBundle(),
        new Stfalcon\Bundle\TinymceBundle\StfalconTinymceBundle()
        new Genemu\Bundle\FormBundle\GenemuFormBundle(),
        new Sonata\CoreBundle\SonataCoreBundle(),
        new Sonata\BlockBundle\SonataBlockBundle(),
        new Knp\Bundle\MenuBundle\KnpMenuBundle(),
        new Sonata\EasyExtendsBundle\SonataEasyExtendsBundle(),
        new Sonata\DoctrineORMAdminBundle\SonataDoctrineORMAdminBundle(),
        new Sonata\AdminBundle\SonataAdminBundle(),
        new FOS\UserBundle\FOSUserBundle(), # if you use FOSUserBundle
        new Sonata\UserBundle\SonataUserBundle('FOSUserBundle'), # if you use FOSUserBundle
        new Axioma\AdminBundle\AxiomaAdminBundle(),


a2lix validation and sluggable
-------------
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

    /**
     * @ORM\Entity()
     * @ORM\Table(name="pages")
     * @Gedmo\TranslationEntity(class="\Axioma\AdminBundle\Entity\Translations\PageTranslation")
     * @AxiomaAssert\Translatable
     */
    class Page { ... }

    4. For your entity field use next annotations:
      - @TranslatableFieldAnnotation(notNull=true) if you want to check field for emptiness (like doctrine NotBlank() validation)

        /**
         * @TranslatableFieldAnnotation(notNull=true)
         * @Gedmo\Translatable
         * @ORM\Column(type="text", nullable=true)
         */
        protected $content;

      - @TranslatableFieldAnnotation(uniqSlug=true) if you want to check slug field for uniqueness

        /**
         * @TranslatableFieldAnnotation(uniqSlug=true)
         * @ORM\Column(type="string", length=255, nullable=true)
         * @Gedmo\Translatable
         * @Gedmo\Slug(fields={"title"})
         */
        protected $slug;


Attach Model
-------------
    coming soon

Form types
-------------
    coming soon

Sortable behavior in list
-------------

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
    $this->lastPosition = $query->select('MAX(o.position)')->getQuery()->getSingleScalarResult();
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
