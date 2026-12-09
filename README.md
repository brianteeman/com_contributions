# Joomla Contributions

A Joomla component originally created to display Brian Teeman's contributions to the Joomla CMS repository. It can be configured to track **any GitHub user in any GitHub repository**.

The component displays two contribution statistics:

- **Merged commits** – the total number of commits authored by the configured GitHub user that are present in the repository's default branch history. This includes commits merged through pull requests opened by other contributors.
- **Open pull requests** – the number of pull requests currently open in the configured repository and authored by that GitHub user.

It also displays a list of those currently open pull requests, including the pull request number, title, target branch, opened and last-updated dates, and selected Joomla workflow status labels.

## What it tracks (and what it doesn't)

The pull request list is deliberately limited to **currently open pull requests**. Synchronisation does not import or retain a historical list of merged or closed pull requests. When a pull request is no longer open, it is removed from the local pull request cache.

The merged-commits figure is an aggregate count from the repository's default branch history; it is not a count of merged pull requests. The component does not build a historical database of a user's pull request activity.

All GitHub data is synchronised into the Joomla database. The frontend reads the local cache and does not make requests to the GitHub API.

## Configuration

Open **Components → Joomla Contributions → Options** and configure:

- **GitHub username** – the account whose contributions should be displayed.
- **GitHub repository** – the repository to check, in `owner/repository` format (for example, `joomla/joomla-cms`).
- **GitHub token** – optional for public repositories, but recommended to increase the GitHub API rate limit. The token is used for read-only API requests.

The default values are `brianteeman` and `joomla/joomla-cms`, but both can be changed to track a different user and repository. The scheduled task uses the same component options; there is no separate GitHub configuration for the task.

## Synchronisation

The component provides a manual synchronisation action in its administrator dashboard. Run this to fetch the latest information immediately.

The synchronisation process:

1. Requests the configured user's currently open pull requests in the configured repository.
2. Retrieves the additional pull request details used by the frontend, including the target branch and draft status.
3. Counts commits authored by the configured user in the repository's default branch history.
4. Updates the local pull request records and the two contribution statistics.
5. Removes cached pull requests that are no longer open.

If synchronisation fails, the task reports the error in its task log rather than treating the run as successful.

## Scheduled task plugin

The package also installs the **Task - Joomla Contributions** plugin. It adds a task type named **Synchronise Joomla pull requests** to Joomla's Scheduled Tasks.

After installing the package:

1. Go to **System → Manage → Plugins** and enable **Task - Joomla Contributions**.
2. Go to **System → Manage → Scheduled Tasks** and create a new task.
3. Select **Synchronise Joomla pull requests** as the task type.
4. Choose the schedule and execution settings you want and save the task.

The scheduled task runs exactly the same synchronisation process as the manual administrator action. It reads the GitHub username, repository and token from the component options, so changing those options also changes what the scheduled task synchronises.

## Frontend display

Create a menu item of type **Joomla Contributions** to display the contribution statistics and open pull request list.

The page shows the merged-commits and open-pull-requests totals, followed by the currently open pull requests ordered by most recently updated. Each entry links to its pull request on GitHub and displays its number, target branch, title, opened date, last-updated date and recognised status labels.

If there are no open pull requests, the page displays an appropriate message. The contribution totals remain available independently of the open pull request list.

## Installation and releases

Install the all-in-one `pkg_contributions.zip` package through **System → Install → Extensions**. It installs the component and scheduled task plugin together.

The GitHub Actions release workflow builds the component and plugin archives, bundles them into the package, verifies the archives and publishes only `pkg_contributions.zip` as a GitHub release asset. GitHub also provides its standard source-code archives.

The package manifest registers the repository's [update.xml](https://github.com/brianteeman/com_contributions/blob/main/update.xml) as the Joomla extension update server. Joomla can discover and install package updates through **System → Update → Extensions**, using the latest release's `pkg_contributions.zip`. The component and task plugin archives remain bundled inside the package rather than being published separately.

To create a release, push a version tag in the format `v1.0.0`. The workflow can also be run manually against an existing tag.

## Changelog and database updates

The extension manifests reference the central [changelog.xml](https://github.com/brianteeman/com_contributions/blob/main/changelog.xml). Add an entry for each released version and for each extension type (component, task plugin and package) so Joomla can display the relevant release notes.

Future database schema changes must be added as versioned SQL files under `admin/sql/updates/mysql/`. The component manifest already points Joomla to this schema update directory.

## License

GNU General Public License version 2 or later.
