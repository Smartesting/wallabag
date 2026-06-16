<?php

namespace Wallabag\Fixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Wallabag\Entity\Entry;
use Wallabag\Entity\Tag;
use Wallabag\Entity\User;

class EntryFixtures extends Fixture implements DependentFixtureInterface
{
    private const ENTRIES = [
        ['Quarterly product research briefing', 'https://example.test/research/product-briefing-q2', 'research.example.test', 9, false, true, '2026-01-15 09:00:00', ['read-it-later', 'research', 'product']],
        ['Self-hosted analytics tools comparison', 'https://example.test/ops/self-hosted-analytics', 'ops.example.test', 7, false, false, '2026-01-12 14:30:00', ['self-hosted', 'open-source', 'privacy']],
        ['Kobo reading workflow for saved articles', 'https://example.test/reading/kobo-workflow', 'reading.example.test', 5, false, true, '2026-01-09 08:15:00', ['ereader', 'kobo', 'read-it-later']],
        ['Privacy-first newsletter capture checklist', 'https://example.test/privacy/newsletter-capture', 'privacy.example.test', 4, false, false, '2025-12-18 16:45:00', ['privacy', 'howto']],
        ['Open source launch plan retrospective', 'https://example.test/product/open-source-launch-retro', 'product.example.test', 11, false, false, '2025-12-05 11:20:00', ['open-source', 'news']],
        ['Pocket migration field notes', 'https://example.test/migration/pocket-field-notes', 'migration.example.test', 6, false, false, '2025-11-21 10:10:00', ['pocket', 'migration', 'tutorial']],
        ['Design systems reading list for winter planning', 'https://example.test/design/winter-reading-list', 'design.example.test', 13, false, false, '2025-11-03 13:00:00', ['review']],
        ['Archive: vendor pricing page snapshot', 'https://example.test/archive/vendor-pricing', 'finance.example.test', 3, true, false, '2025-10-18 09:25:00', ['review']],
        ['Archive: Omnivore export cleanup guide', 'https://example.test/archive/omnivore-export-cleanup', 'migration.example.test', 8, true, true, '2025-10-02 12:40:00', ['omnivore', 'migration', 'howto']],
        ['Archive: team offsite venue notes', 'https://example.test/archive/team-offsite-venues', 'people.example.test', 2, true, false, '2025-09-14 15:35:00', ['news']],
        ['Archive: old mobile reader bug report', 'https://example.test/archive/mobile-reader-bug', 'qa.example.test', 6, true, false, '2025-08-29 17:05:00', ['wallabag', 'review']],
        ['Archive: RSS discovery sources from last year', 'https://example.test/archive/rss-discovery-sources', 'reading.example.test', 10, true, false, '2025-07-11 07:50:00', ['read-it-later', 'tutorial']],
    ];

    public function load(ObjectManager $manager): void
    {
        $user = $this->getReference('dev-user', User::class);

        foreach (self::ENTRIES as $index => [$title, $url, $domain, $readingTime, $archived, $starred, $createdAt, $tags]) {
            $entry = new Entry($user);
            $date = new \DateTimeImmutable($createdAt);

            $entry->setTitle($title);
            $entry->setUrl($url);
            $entry->setGivenUrl($url);
            $entry->setDomainName($domain);
            $entry->setReadingTime($readingTime);
            $entry->setLanguage('en');
            $entry->setMimetype('text/html');
            $entry->setHttpStatus('200');
            $entry->setCreatedAt($date);
            $entry->setPublishedAt($date);
            $entry->setContent(sprintf('<article><h1>%s</h1><p>This deterministic seed article belongs to the product research reading queue.</p><p>It gives browser scenarios stable text, tags, and state without fetching the public web.</p></article>', htmlspecialchars($title, \ENT_QUOTES)));

            if ($archived) {
                $entry->setArchived(true);
                $entry->setArchivedAt($date->modify('+2 days'));
            }

            if ($starred) {
                $entry->setStarred(true);
                $entry->setStarredAt($date->modify('+1 day'));
            }

            foreach ($tags as $tagReference) {
                $entry->addTag($this->getReference('tag-' . $tagReference, Tag::class));
            }

            $manager->persist($entry);
            $manager->flush();

            $this->addReference('entry-' . $index, $entry);
        }
    }

    public function getDependencies(): array
    {
        return [
            TaggingRuleFixtures::class,
            TagFixtures::class,
        ];
    }
}
