Axioma Admin Bundle
======================

The Bundle extends Sonata Admin Bundle and adds some new functions

Features
-------------

    - Adds Admin Dashboard with icons
    - Adds Attach form type
    - Adds Image form type
    - Adds Video form type
    - Adds Tree (nested set) choice form type
    - Adds Sortable behaviour in admin list
    - Adds AttachModel for File Attaching to entity
    - Adds Custom tabs behaviour in edit/create mode (WIP)
    - Adds Sortable column list in admin list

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
        "new Axioma\AdminBundle\AdminBundle(),"

    - Install new assets:
        php app/console assets:publish web --symlink


Configuration
-------------
    1. Import form resources from
    2. Add admin bundle into assetic
    3. Configure sonata admin bundle to use new dashboard
    4. Enable new feautures

    # Add to parameters.yml:
    Add axioma.admin.enable_slug_translations: 0 to parameters.yml to disable i18n slug listener    
    
    axioma:
        admin_extend_tabs: true to enable ajax tabs
        admin_extend_list: true to enable custom list page

    # Add to config.yml
    twig:
        debug:            "%kernel.debug%"
        strict_variables: "%kernel.debug%"
        form:
            resources:
                - 'AdminBundle::form_fields.html.twig'
        globals:
            axioma: %axioma%


    assetic:
        debug:          %kernel.debug%
        use_controller: false
        bundles:        [AdminBundle]

    sonata_admin:
        templates:
            layout:     SonataAdminBundle::custom_layout.html.twig
            ajax:       SonataAdminBundle::ajax_layout.html.twig
            dashboard:  AdminBundle:Admin:dashboard.html.twig
            list_block: AdminBundle:Admin:item_list.html.twig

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
            resource: "@AdminBundle/Resources/config/routing.yml"
            prefix:   /

    # Include bundles in AppKernel.php:
        new Stfalcon\Bundle\TinymceBundle\StfalconTinymceBundle()
        new Genemu\Bundle\FormBundle\GenemuFormBundle(),
        new FOS\JsRoutingBundle\FOSJsRoutingBundle(),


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