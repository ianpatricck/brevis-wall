/* ---------------------------------
 * Função que faz uma requisição e
 * deleta o card selecionado.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const deleteCard = async (cardId) => {
  try {
    const response = await api.delete("/cards/" + cardId);
    const data = response.data ?? [];

    if (data.status == 201) {
      return data;
    }

  } catch (error) {
    console.error(error);
    return [];
  }
}

export { deleteCard };
