<?php
/**
 * COPYRIGHT NOTICE
 * Copyright (c) 2021 Neue Rituale GbR
 * @author NR <code@neuerituale.com>
 */

namespace ProcessWire;

/**
 * @global MarkupAdminDataTable $table
 * @global string $notes
 * @global string $actionField
 * @global array $actions
 * @global PageArray $actionPages
 * @global Modules $modules
 * @global WireArray $feeds
 * @global array $subscriptionLinks
 * @global Page $page
 * @global WireDateTime $datetime
 * @global Session $session
 * @global Sanitizer $sanitizer
 */


?>


<?php if(!$feeds->count()) : ?>
	<div class="uk-card uk-card-primary uk-margin">
		<div>
			<div class="uk-card-body uk-text-lead uk-text-muted uk-padding-small uk-text-center">
				<?= __('Add a podcast feed'); ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php foreach($feeds as $feed) :
	$updateUrl = $page->url . 'update/' . $feed->id . '/';
	$deleteUrl = $page->url . 'delete/' . $feed->id . '/';

	if(count($subscriptionLinks)) {

		/** @var InputfieldForm $subscriptionLinksform */
		$subscriptionLinksform = $modules->get('InputfieldForm');

		/** @var InputfieldFieldset $subscriptionLinksFieldset */
		$subscriptionLinksFieldset = $modules->get('InputfieldFieldset');
		$subscriptionLinksFieldset->skipLabel = Inputfield::collapsedBlank;
		$subscriptionLinksFieldset->addClass('InputfieldIsClear');
		$subscriptionLinksFieldset->set('contentClass', 'uk-padding-remove');
		$subscriptionLinksFieldset->themeBorder = 'none';

		// Url fields
		foreach($subscriptionLinks as $name => $label) {
			$value = $feed->meta && $feed->meta->subscriptionLinks && property_exists($feed->meta->subscriptionLinks, $name)
				? $feed->meta->subscriptionLinks->{$name}
				: ''
				;


			$subscriptionLinksFieldset->add([
				'type' => 'Url',
				'name' => $name,
				'label' => $label,
				'value' => $value,
				'placeholder' => 'https://...',
				'noRelative' => true,
				'useLanguages' => false,
				'wrapClass' => 'InputfieldNoBorder',
				'headerClass' => 'uk-padding-remove-top',
				'columnWidth' => 50,
				'collapsed' => Inputfield::collapsedNever,
			]);
		}

		// feed ID
		$subscriptionLinksFieldset->add([
			'type' => 'Hidden',
			'name' => 'feedId',
			'value' => $feed->id
		]);

		// Add fieldset
		$subscriptionLinksform->add($subscriptionLinksFieldset);

		// Save
		$subscriptionLinksform->add([
			'type' => 'Submit',
			'name' => 'feedmeta',
			'columnWidth' => 100,
			'wrapClass' => 'uk-child-width-1-2',
			'value' => __('Save changes')
		]);

	}

	?>

	<div class="podcast-card uk-card uk-card-default uk-grid-collapse uk-margin" uk-grid>

		<div class="podcast-cover uk-card-media-left uk-background-muted">
			<?php if($feed->artwork_url) : ?>
				<img src="<?= $feed->artwork_url; ?>" alt="">
			<?php endif; ?>
		</div>

		<div class="podcast-content">
			<div class="uk-card-body uk-padding-remove-bottom">
				<h3 class="uk-card-title uk-margin-remove-bottom"><?= $feed->title; ?></h3>
				<p class="uk-text-small uk-text-muted uk-margin-remove-top"><?= $feed['feed_url']; ?></p>
				<p class="podcast-description" title="<?= $sanitizer->entities1($feed->description); ?>"><?= $feed->description; ?></p>
				<?php if(isset($subscriptionLinksform) && $subscriptionLinksform instanceof InputfieldForm) : ?>
					<div id="subscription-links-<?= $feed->id; ?>" hidden><?= $subscriptionLinksform->render(); ?></div>
				<?php endif; ?>
			</div>
			<div class="podcast-footer uk-card-footer uk-margin-top">
				<div class="podcast-badges">
					<span class="uk-badge uk-padding-small uk-background-secondary uk-text-emphasis"><?= sprintf(__('%s Episodes'), $feed->media_count); ?></span>
					<span class="uk-badge uk-padding-small uk-background-secondary uk-text-emphasis"><?= sprintf(__('Updated: %s'), $datetime->relativeTimeStr($feed->modified)); ?></span>
				</div>
				<div class="podcast-actions">
					<form method="post" action="<?= $updateUrl; ?>">
						<?= $session->CSRF->renderInput(); ?>
						<button
							type="submit"
							formaction="<?= $deleteUrl; ?>"
							data-podcast-confirm="<?= $sanitizer->entities1(sprintf(__('Delete podcast "%s"?'), $feed->title)); ?>"
							data-podcast-confirm-message="<?= $sanitizer->entities1(__('The subscription will be removed. Episode pages that were already created are kept.')); ?>"
							title="<?= __('Delete this feed'); ?>"
							class="uk-button uk-button-text"
						><?= _x('Delete', 'Button'); ?></button>
						<button type="submit" title="<?= __('Update this feed'); ?>" class="uk-button uk-button-text"><?= _x('Update', 'Button'); ?></button>
					</form>
					<?php if(isset($subscriptionLinksform) && $subscriptionLinksform instanceof InputfieldForm) : ?>
						<span uk-toggle="target: #subscription-links-<?= $feed->id; ?>; animation: uk-animation-fade" class="uk-button uk-button-text"><?= _x('Subscription links', 'Button'); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</div>

	</div>

<?php endforeach; ?>

<?php
$form = $modules->get('InputfieldForm');

$form->add([
	'type' => 'url',
	'name' => 'feed_url',
	'label' => __('Feed URL'),
	'notes' => __('Podcast XML Feed ([Example](https://cyber.harvard.edu/rss/rss.html))'),
	'required' => true,
	'placeholder' => 'https://...',
	'noRelative' => true,
	'useLanguages' => false,
	'wrapClass' => 'InputfieldNoBorder',
	'collapsed' => Inputfield::collapsedNever,
]);

$form->add([
	'type' => 'submit',
	'name' => 'submit',
	'value' => __('Add Feed')
]);


?>
<div class="uk-card uk-card-default uk-margin">
	<div>
		<div class="uk-card-body">
			<?= $form->render(); ?>
		</div>
	</div>
</div>
