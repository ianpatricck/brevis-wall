/**
 * Ajusta o formato do JSON dos cards para serem exibidos
 * dentro do Canva.
 *
 * @param {array} boardsResponse
 * @returns {object}
 */
export default function adjustCardsFormat(boardsResponse) {
  let cardsIndexMap = {};
  boardsResponse.forEach((board) => {
    Object.entries(board.cards).map(([key, value]) => {
      cardsIndexMap[key] = value.name;
    });

    const cards = {};
    Object.entries(board.cards).forEach(([key, value]) => {
      cards[key] = value.tasks;
    });

    board.cards = cards;
  });

  return cardsIndexMap;
}
