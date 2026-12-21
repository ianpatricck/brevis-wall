/* ---------------------------------
 * Função que faz uma requisição e
 * busca todos os cards do respectivo
 * board selecionado.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const getCards = async (boardId) => {
  try {
    const response = await api.get("/cards", {
      params: {
        boardId: boardId
      }
    });

    const data = response.data ?? [];

    if (data.length) {
      return data;
    }

  } catch (error) {
    console.error(error);
    return [];
  }
}

export { getCards };
