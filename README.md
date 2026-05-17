# phpex-user-login-role-profile-crud
PHP Example with user login, user roles and user profiles CRUD

# Running

Use docker compose:

```
$> docker compose up
```

Navigate to `http://localhost:8080`

# Goal

Write basic PHP application using AI agents:
 * JetBrains Junie in auto mode, allowing it to use random model, Google Gemini 3 or Claude Sonnet 4.x
 * GitHub Copilot in auto mode, allowing it to use random model, GPT-5 or Claude Sonnet

# Method

Use plain-English conversation with an built-in agent. Use agents without much of customization, tweaking or *maxxing. Explore capabilities of agents provided by commercial vendors. No use or any guardrails, claude files or else, other than implicitly provided by vendor.

Use no special language tricks or lingo. Use simplest prompts, very similar to communication with human developer:

 * I want Dashboard, User List and Sign Out links to be located on the top navbar, not inside central card, please fix

 * Let's add role-based security to the project. Add a service to check roles, extend User to store roles assigned. List roles assigned to user on Account page. There are 2 roles: "user" and "admin"

 * On show.php add a line with User's roles list

 * Let's create Edit profile feature where user can edit own login, password and name details. Create a form in account/edit , create a button, action and model changes to support Editing Account profile

 * Don't need separate Login, remove it from dashboard

 * Add 2 fields to change password, verify that passwords match

 * Allow regular users (those with User role) to see user list and user profile, but not edit

# Results

Both agents understand and execute tasks without major issues. Tasks were executed fast and after manual review, accepted to Git.

Agents can invent a feature they weren't asked for, like they added extra 'Login' field to existing 'Email' field on the form, which was never asked or mentioned.

Somehow HTML was broken couple of times, abruptly cut in between markup. Had to manually remove and ask for a fix.

If not asked directly, the agent not writes unit-tests. However during code creation, agent creates temporary test scripts, runs them to verify code in development, and afterwards removes these tests scripts.

Conclusion: commercial coding agents can be used for development without additional tweaking. To be continued.
