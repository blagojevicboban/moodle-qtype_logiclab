@qtype @qtype_logiclab
Feature: Preview a LogicLab circuit question
  As a teacher
  In order to verify my LogicLab circuit questions work for students
  I need to preview them

  Background:
    Given the following "users" exist:
      | username |
      | teacher  |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | C1     | editingteacher |
    And the following "question categories" exist:
      | contextlevel | reference | name           |
      | Course       | C1        | Test questions |
    And the following "questions" exist:
      | questioncategory | qtype    | name         | template |
      | Test questions   | logiclab | logiclab-001 | andgate  |

  Scenario: Preview a LogicLab question renders its prompt and container
    When I am on the "logiclab-001" "core_question > preview" page logged in as teacher
    Then I should see "Build a two-input AND circuit."
    And ".qtype-logiclab-mount" "css_element" should exist

  @javascript
  Scenario: Preview a LogicLab question renders the interactive workspace
    When I am on the "logiclab-001" "core_question > preview" page logged in as teacher
    Then I should see "Build a two-input AND circuit."
    And ".logiclab-workspace" "css_element" should exist
    And ".logiclab-svg" "css_element" should exist
