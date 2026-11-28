<?php
/**
 *------
 * BGA framework: © Gregory Isabelli <gisabelli@boardgamearena.com> & Emmanuel Colin <ecolin@boardgamearena.com>
 * Tichu implementation : © Yannick Priol <camertwo@hotmail.com>
 *
 * This code has been produced on the BGA studio platform for use on http://boardgamearena.com.
 * See http://en.boardgamearena.com/#!doc/Studio for more information.
 * -----
 *
 * tichu.action.php
 *
 * Tichu main action entry point
 *
 *
 * In this file, you are describing all the methods that can be called from your
 * user interface logic (javascript).
 *
 * If you define a method "myAction" here, then you can call it from your javascript code with:
 * this.ajaxcall( "/tichu/tichu/myAction.html", ...)
 *
 */

/**
 * @property Tichu $game
 * @method void trace(string $message)
 */
class action_tichu extends APP_GameAction
{
  // Constructor: please do not modify
  public function __default(): void
  {
    if ($this->isArg("notifwindow")) {
      $this->view = "common_notifwindow";
      $this->viewArgs["table"] = $this->getArg("table", AT_posint, true);
    } else {
      $this->view = "tichu_tichu";
      $this->trace("Complete reinitialization of board game");
    }
  }

  // TODO: defines your action entry points there

  public function grandTichuBet(): void
  {
    $this->setAjaxMode();
    $bet = $this->getArg("bet", AT_enum, true, false, ["0", "200"]);
    $this->game->grandTichuBet($bet);
    $this->ajaxResponse();
  }

  public function tichuBet(): void
  {
    $this->setAjaxMode();
    $bet = $this->getArg("bet", AT_enum, true, false, ["100"]);
    $requireConfirm = (bool) $this->getArg("confirm", AT_bool, false, false);
    $this->game->tichuBet(false, null, $requireConfirm);
    $this->ajaxResponse();
  }

  public function confirmTichu(): void
  {
    $this->setAjaxMode();
    $bet = $this->getArg("bet", AT_enum, true, false, ["0", "100", "200"]);
    $rawSeenCalls = $this->getArg("seenCalls", AT_posint, false, null);
    $seenCalls = $rawSeenCalls !== null ? (int) $rawSeenCalls : null;
    $this->game->confirmTichu($bet, $seenCalls);
    $this->ajaxResponse();
  }

  public function makeAWish(): void
  {
    $this->setAjaxMode();
    $wish = $this->getArg("wish", AT_posint, true);
    $this->game->makeAWish($wish);
    $this->ajaxResponse();
  }

  public function choosePhoenix(): void
  {
    $this->setAjaxMode();
    $phoenixValue = $this->getArg("phoenixValue", AT_posint, false, null);
    $this->game->choosePhoenix($phoenixValue);
    $this->ajaxResponse();
  }

  public function playCombo(): void
  {
    $this->setAjaxMode();
    $cards_raw = (string) $this->getArg("cards", AT_numberlist, true);

    $cards = strlen($cards_raw) == 0 ? [] : explode(";", $cards_raw);

    $this->game->playCombo($cards);
    $this->ajaxResponse();
  }

  public function playBomb(): void
  {
    $this->setAjaxMode();
    $cards_raw = (string) $this->getArg("cards", AT_numberlist, true);

    $cards = strlen($cards_raw) == 0 ? [] : explode(";", $cards_raw);

    $this->game->playBomb($cards);
    $this->ajaxResponse();
  }

  public function pass(): void
  {
    $this->setAjaxMode();
    $onlyOnce = $this->getArg("onlyOnce", AT_bool, false, null);
    $this->game->pass($onlyOnce);
    $this->ajaxResponse();
  }

  public function cancelAutopass(): void
  {
    $this->setAjaxMode();
    $this->game->cancelAutopass();
    $this->ajaxResponse();
  }

  // DANGER: The actual action is named "giveCards".
  public function giveTheCards(): void
  {
    $this->setAjaxMode();
    $cards_raw = (string) $this->getArg("cards", AT_numberlist, true);
    // Removing last ';' if exists
    if (substr($cards_raw, -1) == ";") {
      $cards_raw = substr($cards_raw, 0, -1);
    }
    $cards = explode(";", $cards_raw);

    $this->game->giveTheCards($cards);
    $this->ajaxResponse();
  }

  public function unpassCards(): void
  {
    $this->setAjaxMode();
    $this->game->unpassCards();
    $this->ajaxResponse();
  }

  public function acceptCards(): void
  {
    $this->setAjaxMode();
    $this->game->acceptCards();
    $this->ajaxResponse();
  }

  public function collect(): void
  {
    $this->setAjaxMode();
    $this->game->collect();
    $this->ajaxResponse();
  }

  public function cancelPhoenix(): void
  {
    $this->setAjaxMode();
    $this->game->cancelPhoenix();
    $this->ajaxResponse();
  }

  public function cancel(): void
  {
    $this->setAjaxMode();
    $this->game->cancel();
    $this->ajaxResponse();
  }

  public function chooseDragonGift(): void
  {
    $this->setAjaxMode();
    $playertogive = $this->getArg("player", AT_posint, true);
    $this->game->chooseDragonGift($playertogive);
    $this->ajaxResponse();
  }

  public function proposeConcede(): void
  {
    $this->setAjaxMode();
    $this->game->proposeConcede();
    $this->ajaxResponse();
  }

  public function respondConcede(): void
  {
    $this->setAjaxMode();
    $accept = (bool) $this->getArg("accept", AT_bool, true);
    $this->game->respondConcede($accept);
    $this->ajaxResponse();
  }

  /*
		Example:

		public function myAction() {
				$this->setAjaxMode();

				// Retrieve arguments
				// Note: these arguments correspond to what has been sent through the javascript "ajaxcall" method
				$arg1 = $this->getArg( "myArgument1", AT_posint, true );
				$arg2 = $this->getArg( "myArgument2", AT_posint, true );

				// Then, call the appropriate method in your game logic, like "playCard" or "myAction"
				$this->game->myAction( $arg1, $arg2 );

				$this->ajaxResponse( );
		}

		*/
}
